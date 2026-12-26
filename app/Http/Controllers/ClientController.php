<?php

namespace App\Http\Controllers;

use App\Models\Form;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Session;

class ClientController extends Controller
{
    /**
     * Columns that may be written to form_data from request input.
     *
     * @var array
     */
    protected $formFields = [
        'Salutation', 'FirstName', 'LastName', 'Phone', 'Mobile', 'Email',
        'AdditionalEmails', 'DOB', 'ServiceRegion', 'PlanStartDate', 'PlanEndDate',
        'NDISNumber', 'ServiceType', 'Note', 'Address1', 'Address2', 'Suburb', 'State',
        'Postcode', 'MonthlyStatementOptOut', 'AccountFile', 'AccountCode',
        'AllInvoicesAutoApproved', 'ClientID', 'ExitOrDeceasedDate',
        'AgreementSignedDate', 'PlanManagementCurrentRate', 'Status',
    ];

    /**
     * Columns a client bulk CSV upload may import.
     *
     * @var array
     */
    protected $csvFields = [
        'Status', 'Salutation', 'FirstName', 'LastName', 'Phone', 'Mobile', 'Email',
        'AdditionalEmails', 'DOB', 'ServiceRegion', 'PlanStartDate', 'PlanEndDate',
        'NDISNumber', 'ServiceType', 'Note', 'Address1', 'Address2', 'Suburb', 'State',
        'Postcode', 'MonthlyStatementOptOut', 'AccountFile', 'AccountCode',
        'AllInvoicesAutoApproved', 'ClientID', 'ExitOrDeceasedDate',
        'AgreementSignedDate', 'PlanManagementCurrentRate',
    ];

    protected $form;

    public function __construct()
    {
        $this->middleware('auth');
        $this->form = new Form();
    }

    /**
     * Create Form.
     */
    public function create()
    {
        $data['category'] = getData('client_category');

        if ((hasRole('admin') || hasRole('staff')) && request()->has('carer')) {
            $data['user_type'] = 'self';
            $data['carer_id'] = (int) request('carer');
        } elseif (hasRole('admin') || hasRole('staff')) {
            $data['user_type'] = 'staff';
            $data['users'] = $this->form->getCarerUsers();
        } else {
            $data['user_type'] = 'self';
            $data['carer_id'] = get('id');
        }

        return view('client.create')->with($data);
    }

    /**
     * Store the new Form Data.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $data = $request->only($this->formFields);
        $data['user_id'] = Auth::id();
        $data['file_id'] = json_encode($this->parseFileIds($request->input('file_ids')));
        $data['Status'] = $data['Status'] ?? 'Active';
        insertData('form_data', $data);

        Session::flash('flash_msg', 'Data Added Successfully');
        Session::flash('class', 'alert alert-success');

        return redirect()->back();
    }

    /**
     * Add Category Form.
     *
     * @return \Illuminate\View\View
     */
    public function category()
    {
        $category = getData('client_category');

        return view('client.category', compact('category'));
    }

    /**
     * Store Category.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function categoryProcess(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        insertData('client_category', [
            'name' => $request->input('name'),
            'slug' => $request->input('slug'),
        ]);

        Session::flash('flash_msg', 'Category Added Successfully');
        Session::flash('class', 'alert alert-success');

        return redirect()->back();
    }

    public function deleteCategory($category_id)
    {
        deleteData('client_category', ['id' => (int) $category_id]);

        Session::flash('flash_msg', 'Category Deleted Successfully');
        Session::flash('class', 'alert alert-success');

        return redirect()->back();
    }

    /**
     * View Form Data.
     *
     * @return \Illuminate\View\View
     */
    public function view()
    {
        $status = request('status');
        $formdata = [];

        if (hasRole('admin') || hasRole('staff')) {
            $formdata = $this->form->getFormData(null, $status !== null ? ['status' => $status] : null);
        }

        $category = getData('client_category');

        return view('client.view', compact('formdata', 'category'));
    }

    /**
     * Get Single form data.
     *
     * @param string $id base64 encoded form id
     *
     * @return \Illuminate\View\View
     */
    public function getFormData($id)
    {
        $id = (int) base64_decode($id, true);
        $user = Form::findOrFail($id);
        $category = getData('client_category');

        return view('client.form_view_single_data', compact('category'))->withUser($user);
    }

    /**
     * Soft Delete Form Data.
     */
    public function delete($id)
    {
        updateData('form_data', ['id' => (int) $id], ['status' => 'DELETED']);

        Session::flash('flash_msg', 'Form Deleted Successfully');
        Session::flash('class', 'alert alert-success');

        return redirect()->back();
    }

    /**
     * Edit Form Data.
     *
     * @return \Illuminate\View\View
     */
    public function edit($form_id)
    {
        $data['category'] = getData('client_category');
        $formdata = $this->form->getFormData((int) $form_id);
        $data['form_data'] = $formdata;

        if (!empty($formdata[0]->file_id)) {
            $file_ids = json_decode($formdata[0]->file_id, true) ?: [];
            $data['files'] = $this->form->getFiles($file_ids);
        } else {
            $data['files'] = null;
        }

        return view('client.edit')->with($data);
    }

    /**
     * Update Form Data.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->only($this->formFields);
        $data['file_id'] = json_encode($this->parseFileIds($request->input('file_ids')));
        $data['user_id'] = Auth::id();

        updateData('form_data', ['id' => (int) $request->input('id')], $data);

        Session::flash('flash_msg', 'Data Updated Successfully');
        Session::flash('class', 'alert alert-success');

        return redirect()->back();
    }

    /**
     * Client Bulk CSV File Upload.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function clientBulkUpload(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $file = $request->file('csv_file');
        $storedName = uniqid('clients_', true).'.csv';
        $path = $file->storeAs('csv', $storedName);

        $imported = $this->parseClientsCsv(storage_path('app/'.$path));

        insertData('files', [
            'file_name'      => $file->getClientOriginalName(),
            'file_type'      => 'csv',
            'path'           => $path,
            'url'            => null,
            'user_id'        => Auth::id(),
            'file_size'      => $this->formatSizeUnits($file->getSize()),
            'file_size_byte' => $file->getSize(),
            'status'         => 'used',
            'description'    => 'Client bulk upload',
        ]);

        if ($imported > 0) {
            Session::flash('flash_msg', "{$imported} client record(s) imported successfully");
            Session::flash('class', 'alert alert-success');
        } else {
            Session::flash('flash_msg', 'No valid client rows were found in the uploaded CSV');
            Session::flash('class', 'alert alert-danger');
        }

        return redirect()->back();
    }

    /**
     * Import client rows from a CSV file on disk.
     *
     * @param string $path
     *
     * @return int number of imported rows
     */
    private function parseClientsCsv($path)
    {
        $handle = fopen($path, 'r');

        if ($handle === false) {
            return 0;
        }

        $header = fgetcsv($handle);
        $imported = 0;

        if (is_array($header)) {
            $header = array_map(function ($column) {
                return trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $column));
            }, $header);

            while (($row = fgetcsv($handle)) !== false) {
                if (count(array_filter($row, function ($value) { return $value !== null && $value !== ''; })) === 0) {
                    continue;
                }

                if (count($row) !== count($header)) {
                    continue;
                }

                $rowData = array_combine($header, $row);
                $data = [];

                foreach ($this->csvFields as $field) {
                    if (array_key_exists($field, $rowData)) {
                        $data[$field] = $rowData[$field];
                    }
                }

                foreach (['PlanStartDate', 'PlanEndDate', 'DOB', 'ExitOrDeceasedDate', 'AgreementSignedDate'] as $dateField) {
                    if (!empty($data[$dateField])) {
                        $data[$dateField] = dateCreate($data[$dateField]);
                    }
                }

                $data['user_id'] = Auth::id();
                $data['Status'] = $data['Status'] ?? 'Active';

                insertData('form_data', $data);
                $imported++;
            }
        }

        fclose($handle);

        return $imported;
    }

    /**
     * Upload documents for a client.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function uploadDocuments(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|integer',
            'subject'     => 'required|string|max:255',
            'client_id'   => 'required|integer',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $clientId = (int) $request->input('client_id');
        $fileIds = $this->parseFileIds($request->input('file_ids'));

        $documentId = insertData('client_documents', [
            'file_id'     => json_encode($fileIds),
            'subject'     => $request->input('subject'),
            'description' => $request->input('description'),
            'category_id' => (int) $request->input('category_id'),
            'uploaded_by' => Auth::id(),
            'client_id'   => $clientId,
        ]);

        foreach ($fileIds as $fileId) {
            updateData('client_files', ['id' => $fileId, 'client_id' => $clientId], [
                'issue_date'  => $request->input('issue_date_'.$fileId),
                'expiry_date' => $request->input('expiry_date_'.$fileId),
                'document_id' => $documentId,
            ]);
        }

        return redirect()->back()
            ->with(['flash_msg' => 'Data Inserted Successfully', 'class' => 'alert alert-success']);
    }

    /**
     * Update a client document and its attached files.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function editUploadDocuments(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id'          => 'required|integer',
            'category_id' => 'required|integer',
            'subject'     => 'required|string|max:255',
            'client_id'   => 'required|integer',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $id = (int) $request->input('id');
        $fileIds = $this->parseFileIds($request->input('file_ids'));

        updateData('client_documents', ['id' => $id], [
            'file_id'     => json_encode($fileIds),
            'subject'     => $request->input('subject'),
            'description' => $request->input('description'),
            'category_id' => (int) $request->input('category_id'),
            'uploaded_by' => Auth::id(),
            'client_id'   => (int) $request->input('client_id'),
        ]);

        foreach ($fileIds as $fileId) {
            updateData('client_files', ['id' => $fileId, 'client_id' => (int) $request->input('client_id')], [
                'issue_date'  => $request->input('issue_date_'.$fileId),
                'expiry_date' => $request->input('expiry_date_'.$fileId),
                'document_id' => $id,
            ]);
        }

        return redirect()->back()
            ->with(['flash_msg' => 'Data Updated Successfully', 'class' => 'alert alert-success']);
    }

    /**
     * Return the latest document of a category for a client.
     *
     * @param Request $request
     *
     * @return string|\Illuminate\View\View
     */
    public function documentDetails(Request $request)
    {
        $categoryId = (int) $request->input('category_id');
        $clientId = (int) $request->input('client_id');
        $documents = Form::getDocuments($categoryId, $clientId);

        if (empty($documents)) {
            return "No Document Found, Please upload from <a href='javascript:void(0)' class='uploadDocs' data-id='{$clientId}'>here</a>";
        }

        $files = 'No File Attached';
        $category = getData('client_category');

        if (!empty($documents->file_id)) {
            $fileIds = json_decode($documents->file_id, true) ?: [];
            $files = Form::getFiles2($fileIds);
        }

        return view('client.view_documents')->with([
            'documents' => $documents,
            'files'     => $files,
            'category'  => $category,
        ]);
    }

    /**
     * Toggle a client record status between Active and Inactive.
     *
     * @param Request $request
     *
     * @return string
     */
    public function changeStatus(Request $request)
    {
        $clientId = (int) $request->input('client_id');
        $currentStatus = (string) $request->input('status');

        $statusMap = [
            'Active'   => 'Inactive',
            'Inactive' => 'Active',
            'Expired'  => 'Active',
        ];

        if (!isset($statusMap[$currentStatus])) {
            abort(422, 'Unsupported status transition.');
        }

        $newStatus = $statusMap[$currentStatus];
        updateData('form_data', ['id' => $clientId], ['Status' => $newStatus]);

        return $newStatus;
    }

    public function clientSentinel()
    {
        $sentinel = getData('client_sentinel');

        return view('sentinel.client_sentinel')->with(['sentinel' => $sentinel]);
    }

    /**
     * Normalise a comma separated list of numeric file ids.
     *
     * @param mixed $value
     *
     * @return array
     */
    private function parseFileIds($value)
    {
        if (is_array($value)) {
            $parts = $value;
        } else {
            $parts = explode(',', (string) $value);
        }

        return array_values(array_filter(array_map('intval', $parts), function ($id) {
            return $id > 0;
        }));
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
