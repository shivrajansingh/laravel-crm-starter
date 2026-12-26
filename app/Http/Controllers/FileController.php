<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Session;

class FileController extends Controller
{
    /**
     * Tables a file may be attached to through the upload endpoints.
     *
     * @var array
     */
    protected $allowedTables = ['files', 'client_files'];

    /**
     * Accepted file extensions.
     *
     * @var array
     */
    protected $allowedExtensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'csv', 'txt'];

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Upload a file for an employee document.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function fileUpload(Request $request)
    {
        return $this->handleUpload($request, false);
    }

    /**
     * Upload a file for a client document.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function fileUpload2(Request $request)
    {
        return $this->handleUpload($request, true);
    }

    /**
     * Legacy dropzone demo page.
     *
     * @return \Illuminate\View\View
     */
    public function home2()
    {
        return view('home2');
    }

    /**
     * Download an uploaded document to authorised users only.
     *
     * @param int $id
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function download($id)
    {
        $id = (int) $id;
        $table = 'files';
        $record = DB::table('files')->where('id', $id)->first();

        if ($record === null) {
            $table = 'client_files';
            $record = DB::table('client_files')->where('id', $id)->first();
        }

        if ($record === null || empty($record->path)) {
            abort(404);
        }

        if (!hasPermission('user.management') && !$this->ownsFile($table, $record)) {
            abort(403);
        }

        $path = storage_path('app/'.ltrim($record->path, '/\\'));

        if (!is_file($path)) {
            abort(404);
        }

        return response()->download($path, $record->file_name ?: basename($path));
    }

    /**
     * Shared upload handling.
     *
     * @param Request $request
     * @param bool    $isClient
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function handleUpload(Request $request, $isClient)
    {
        $request->validate([
            'file'       => 'required|file|max:10240',
            'table_name' => 'sometimes|string|in:'.implode(',', $this->allowedTables),
        ]);

        $file = $request->file('file');

        if ($file === null || !$file->isValid()) {
            return response()->json(['error' => 'Upload failed'], 422);
        }

        $extension = strtolower($file->getClientOriginalExtension());

        if (!in_array($extension, $this->allowedExtensions, true)) {
            return response()->json(['error' => 'Unsupported file type'], 422);
        }

        $table = $request->input('table_name', $isClient ? 'client_files' : 'files');

        if ($isClient && $table !== 'client_files') {
            $table = 'client_files';
        }

        if (!$isClient && $table !== 'files') {
            $table = 'files';
        }

        $year = date('Y');
        $month = date('m');
        $relativeDir = 'uploads/'.$year.'/'.$month;
        $uniqueName = Str::random(24).'.'.$extension;
        $file->storeAs($relativeDir, $uniqueName);

        $fileSize = $file->getSize();
        $record = [
            'file_name'      => $file->getClientOriginalName(),
            'file_type'      => $extension,
            'path'           => $relativeDir.'/'.$uniqueName,
            'url'            => '',
            'file_size'      => $this->formatSizeUnits($fileSize),
            'file_size_byte' => $fileSize,
            'description'    => (string) $request->input('description', ''),
        ];

        if ($isClient) {
            $record['client_id'] = (int) $request->input('client_id');
            $record['uploaded_by'] = Auth::id();
        } else {
            $record['user_id'] = Auth::id();
        }

        $saveId = insertData($table, $record);
        $url = 'files/download/'.$saveId;

        updateData($table, ['id' => $saveId], [
            'url'   => $url,
            'thumb' => $url,
        ]);

        $record['file_id'] = $saveId;
        $record['url'] = $url;
        $record['thumb'] = $url;

        return response()->json($record);
    }

    /**
     * Determine whether the current user uploaded the file or owns its document.
     *
     * @param string  $table
     * @param object  $record
     *
     * @return bool
     */
    protected function ownsFile($table, $record)
    {
        $userId = Auth::id();

        if ($userId === null) {
            return false;
        }

        if ($table === 'files') {
            if ((int) $record->user_id === (int) $userId) {
                return true;
            }

            if (!empty($record->document_id)) {
                return DB::table('documents')
                    ->where('id', $record->document_id)
                    ->where('user_id', $userId)
                    ->exists();
            }

            return false;
        }

        if ((int) $record->uploaded_by === (int) $userId) {
            return true;
        }

        if (!empty($record->document_id)) {
            return DB::table('client_documents')
                ->where('id', $record->document_id)
                ->where('uploaded_by', $userId)
                ->exists();
        }

        return false;
    }

    private function formatSizeUnits($bytes)
    {
        if ($bytes >= 1073741824) {
            return round(number_format($bytes / 1073741824, 2)).' GB';
        } elseif ($bytes >= 1048576) {
            return round(number_format($bytes / 1048576, 2)).' MB';
        } elseif ($bytes >= 1024) {
            return round(number_format($bytes / 1024, 2)).' KB';
        } elseif ($bytes > 1) {
            return $bytes.' bytes';
        } elseif ($bytes == 1) {
            return $bytes.' byte';
        }

        return '0 bytes';
    }
}
