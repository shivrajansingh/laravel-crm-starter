<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\User;
use App\Traits\CaptureIpTrait;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Image;
use jeremykenedy\LaravelRoles\Models\Role;
use Session;

class UsersManagementController extends Controller
{
    /**
     * Columns that may be written to users from the employee forms.
     *
     * @var array
     */
    protected $employeeFields = [
        'first_name', 'last_name', 'date_of_birth', 'gender', 'phone',
        'home_address', 'next_of_kin', 'emergency_contact', 'start_date', 'termination_date',
    ];

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $status = request('status');
        $pagintaionEnabled = config('usersmanagement.enablePagination');

        if ($pagintaionEnabled) {
            $users = User::paginate(config('usersmanagement.paginateListSize'));
        } elseif ($status !== null) {
            $users = User::where('status', $status)->get();
        } else {
            $users = User::all();
        }

        $roles = Role::all();
        $permission = [
            'create' => hasPermission('create.users'),
            'edit'   => hasPermission('edit.users'),
            'delete' => hasPermission('delete.users'),
        ];
        $category = getData('category');

        return view('usersmanagement.show-users', compact('users', 'roles', 'category'))->with($permission);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('usersmanagement.create-user')->with(['roles' => $this->assignableRoles()]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'                  => 'required|max:255|unique:users',
            'first_name'            => 'nullable|string|max:255',
            'last_name'             => 'nullable|string|max:255',
            'email'                 => 'required|email|max:255|unique:users',
            'password'              => 'required|min:8|max:60|confirmed',
            'password_confirmation' => 'required|same:password',
            'role'                  => 'required|integer|exists:roles,id',
            'date_of_birth'         => 'nullable|string|max:255',
            'gender'                => 'nullable|string|max:255',
            'phone'                 => 'nullable|string|max:255',
            'home_address'          => 'nullable|string|max:1000',
            'next_of_kin'           => 'nullable|string|max:1000',
            'emergency_contact'     => 'nullable|string|max:1000',
            'start_date'            => 'nullable|string|max:255',
            'termination_date'      => 'nullable|string|max:255',
        ], [
            'name.unique'       => trans('auth.userNameTaken'),
            'name.required'     => trans('auth.userNameRequired'),
            'email.required'    => trans('auth.emailRequired'),
            'email.email'       => trans('auth.emailInvalid'),
            'password.required' => trans('auth.passwordRequired'),
            'password.min'      => trans('auth.PasswordMin'),
            'password.max'      => trans('auth.PasswordMax'),
            'role.required'     => trans('auth.roleRequired'),
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $role = Role::findOrFail((int) $request->input('role'));
        $this->authorizeRoleAssignment($role);

        $ipAddress = new CaptureIpTrait();
        $profile = new Profile();

        $user = User::create([
            'name'             => $request->input('name'),
            'first_name'       => $request->input('first_name'),
            'last_name'        => $request->input('last_name'),
            'email'            => $request->input('email'),
            'password'         => bcrypt($request->input('password')),
            'token'            => Str::random(64),
            'admin_ip_address' => $ipAddress->getClientIp(),
            'activated'        => 1,
            'date_of_birth'    => $request->input('date_of_birth'),
            'gender'           => $request->input('gender'),
            'phone'            => $request->input('phone'),
            'home_address'     => $request->input('home_address'),
            'next_of_kin'      => $request->input('next_of_kin'),
            'emergency_contact'=> $request->input('emergency_contact'),
            'start_date'       => $request->input('start_date'),
            'termination_date' => $request->input('termination_date'),
            'status'           => 'ACTIVE',
        ]);

        $user->profile()->save($profile);
        $user->attachRole($role);
        $user->save();

        return redirect('users')->with('success', trans('usersmanagement.createSuccess'));
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = User::findOrFail($id);
        $category = getData('category');

        return view('usersmanagement.show-user', compact('category'))->withUser($user);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = $this->assignableRoles();
        $currentRole = $user->roles->first();

        return view('usersmanagement.edit-user')->with([
            'user'        => $user,
            'roles'       => $roles,
            'currentRole' => $currentRole,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->hasRole('admin') && !hasRole('admin')) {
            abort(403, 'Only administrators can edit administrator accounts.');
        }

        $validator = Validator::make($request->all(), [
            'name'           => 'required|max:255|unique:users,name,'.$user->id,
            'first_name'     => 'nullable|string|max:255',
            'last_name'      => 'nullable|string|max:255',
            'email'          => 'nullable|email|max:255|unique:users,email,'.$user->id,
            'password'       => 'nullable|confirmed|min:8|max:60',
            'role'           => 'nullable|integer|exists:roles,id',
            'date_of_birth'  => 'nullable|string|max:255',
            'gender'         => 'nullable|string|max:255',
            'phone'          => 'nullable|string|max:255',
            'home_address'   => 'nullable|string|max:1000',
            'next_of_kin'    => 'nullable|string|max:1000',
            'emergency_contact' => 'nullable|string|max:1000',
            'start_date'     => 'nullable|string|max:255',
            'termination_date' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $ipAddress = new CaptureIpTrait();

        $user->name = $request->input('name');

        foreach ($this->employeeFields as $field) {
            $user->{$field} = $request->input($field);
        }

        if ($request->filled('email')) {
            $user->email = $request->input('email');
        }

        if ($request->filled('password')) {
            $user->password = bcrypt($request->input('password'));
        }

        $userRole = $request->input('role');

        if ($userRole !== null && $userRole !== '') {
            $role = Role::findOrFail((int) $userRole);
            $this->authorizeRoleAssignment($role);
            $user->detachAllRoles();
            $user->attachRole($role);
        }

        $user->updated_ip_address = $ipAddress->getClientIp();
        $user->save();

        return back()->with('success', trans('usersmanagement.updateSuccess'));
    }

    /**
     * Remove the specified resource from storage (soft delete).
     *
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $currentUser = Auth::user();
        $user = User::findOrFail($id);
        $ipAddress = new CaptureIpTrait();

        if ($user->id == $currentUser->id) {
            return back()->with('error', trans('usersmanagement.deleteSelfError'));
        }

        if ($user->hasRole('admin') && !hasRole('admin')) {
            abort(403, 'Only administrators can delete administrator accounts.');
        }

        $user->deleted_ip_address = $ipAddress->getClientIp();
        $user->save();
        $user->delete();

        return redirect('users')->with('success', trans('usersmanagement.deleteSuccess'));
    }

    /**
     * Search users for the AJAX user picker.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(Request $request)
    {
        $searchTerm = (string) $request->input('user_search_box');

        $validator = Validator::make($request->all(), [
            'user_search_box' => 'required|string|max:255',
        ], [
            'user_search_box.required' => 'Search term is required',
            'user_search_box.string'   => 'Search term has invalid characters',
            'user_search_box.max'      => 'Search term has too many characters - 255 allowed',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $results = User::with('roles')
            ->where('id', 'like', $searchTerm.'%')
            ->orWhere('name', 'like', $searchTerm.'%')
            ->orWhere('email', 'like', $searchTerm.'%')
            ->get();

        return response()->json($results);
    }

    /**
     * Employee bulk CSV upload.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function userBulkUpload(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $file = $request->file('csv_file');
        $storedName = uniqid('employees_', true).'.csv';
        $path = $file->storeAs('csv', $storedName);
        $result = $this->parseUsersCsv(storage_path('app/'.$path));

        insertData('files', [
            'file_name'      => $file->getClientOriginalName(),
            'file_type'      => 'csv',
            'path'           => $path,
            'url'            => null,
            'user_id'        => Auth::id(),
            'file_size'      => $this->formatSizeUnits($file->getSize()),
            'file_size_byte' => $file->getSize(),
            'status'         => 'used',
            'description'    => 'Employee bulk upload',
        ]);

        if ($result['imported'] > 0) {
            Session::flash('flash_msg', "{$result['imported']} employee(s) imported successfully");
            Session::flash('class', 'alert alert-success');
        } else {
            Session::flash('flash_msg', 'No valid employee rows were found in the uploaded CSV');
            Session::flash('class', 'alert alert-danger');
        }

        return redirect()->back();
    }

    /**
     * Import employees from a CSV file on disk.
     *
     * Expected columns: First Name, Last Name, Password, Date Of Birth, Gender,
     * Email, Phone, Home Address, Next of Kin, Emergency Contact, Position,
     * Start Date, Termination Date.
     *
     * @param string $path
     *
     * @return array{imported:int, errors:array}
     */
    private function parseUsersCsv($path)
    {
        $imported = 0;
        $errors = [];
        $handle = fopen($path, 'r');

        if ($handle === false) {
            return ['imported' => 0, 'errors' => ['Unable to read the uploaded file.']];
        }

        $header = fgetcsv($handle);

        if (!is_array($header)) {
            fclose($handle);

            return ['imported' => 0, 'errors' => ['The uploaded file is empty.']];
        }

        $header = array_map(function ($column) {
            return trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $column));
        }, $header);

        $positions = [
            'carer' => 'carer',
            'staff' => 'staff',
            'admin' => 'admin',
            'user'  => 'user',
        ];

        $rowNumber = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;

            if (count(array_filter($row, function ($value) { return $value !== null && $value !== ''; })) === 0) {
                continue;
            }

            if (count($row) !== count($header)) {
                $errors[] = "Row {$rowNumber}: column count does not match the header.";
                continue;
            }

            $data = array_combine($header, $row);

            $firstName = trim((string) ($data['First Name'] ?? ''));
            $lastName = trim((string) ($data['Last Name'] ?? ''));
            $email = trim((string) ($data['Email'] ?? ''));
            $password = (string) ($data['Password'] ?? '');
            $position = strtolower(trim((string) ($data['Position'] ?? '')));

            if ($firstName === '' || $lastName === '' || $email === '' || $password === '') {
                $errors[] = "Row {$rowNumber}: First Name, Last Name, Password and Email are required.";
                continue;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Row {$rowNumber}: invalid email address.";
                continue;
            }

            if (!isset($positions[$position])) {
                $errors[] = "Row {$rowNumber}: Position must be admin, staff, carer or user.";
                continue;
            }

            if (User::withTrashed()->where('email', $email)->exists()) {
                $errors[] = "Row {$rowNumber}: email already exists.";
                continue;
            }

            $role = Role::where('slug', $positions[$position])->first();

            if ($role === null || ($positions[$position] === 'admin' && !hasRole('admin'))) {
                $errors[] = "Row {$rowNumber}: you are not allowed to assign the {$position} role.";
                continue;
            }

            $username = strtolower(preg_replace('/[^a-z0-9]+/i', '_', $firstName.'_'.$lastName));

            if (User::withTrashed()->where('name', $username)->exists()) {
                $username .= '_'.Str::lower(Str::random(6));
            }

            $ipAddress = new CaptureIpTrait();

            $user = User::create([
                'name'              => $username,
                'first_name'        => $firstName,
                'last_name'         => $lastName,
                'password'          => bcrypt($password),
                'date_of_birth'     => (string) ($data['Date Of Birth'] ?? ''),
                'gender'            => (string) ($data['Gender'] ?? ''),
                'email'             => $email,
                'phone'             => (string) ($data['Phone'] ?? ''),
                'home_address'      => (string) ($data['Home Address'] ?? ''),
                'next_of_kin'       => (string) ($data['Next of Kin'] ?? ''),
                'emergency_contact' => (string) ($data['Emergency Contact'] ?? ''),
                'start_date'        => !empty($data['Start Date']) ? $data['Start Date'] : null,
                'termination_date'  => !empty($data['Termination Date']) ? $data['Termination Date'] : null,
                'token'             => Str::random(64),
                'admin_ip_address'  => $ipAddress->getClientIp(),
                'activated'         => 1,
                'status'            => 'ACTIVE',
            ]);

            $user->profile()->save(new Profile());
            $user->attachRole($role);
            $user->save();
            $imported++;
        }

        fclose($handle);

        return ['imported' => $imported, 'errors' => $errors];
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

    /**
     * Attach a document record to an employee.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function uploadDocuments(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id'     => 'required|integer',
            'subject'         => 'required|string|max:255',
            'reminder_status' => 'required|in:on,off',
            'user_id'         => 'required|integer|exists:users,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $userId = (int) $request->input('user_id');
        $fileIds = $this->parseFileIds($request->input('file_ids'));

        $documentId = insertData('documents', [
            'file_id'         => json_encode($fileIds),
            'subject'         => $request->input('subject'),
            'description'     => $request->input('description'),
            'category_id'     => (int) $request->input('category_id'),
            'uploaded_by'     => Auth::id(),
            'user_id'         => $userId,
            'reminder_status' => $request->input('reminder_status'),
        ]);

        foreach ($fileIds as $fileId) {
            updateData('files', ['id' => $fileId, 'user_id' => $userId], [
                'issue_date'  => $request->input('issue_date_'.$fileId),
                'expiry_date' => $request->input('expiry_date_'.$fileId),
                'document_id' => $documentId,
            ]);
        }

        return redirect()->back()
            ->with(['flash_msg' => 'Data Inserted Successfully', 'class' => 'alert alert-success']);
    }

    /**
     * Update an employee document and its attached files.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function editUploadDocuments(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id'              => 'required|integer',
            'category_id'     => 'required|integer',
            'subject'         => 'required|string|max:255',
            'reminder_status' => 'required|in:on,off',
            'user_id'         => 'required|integer|exists:users,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $id = (int) $request->input('id');
        $userId = (int) $request->input('user_id');
        $fileIds = $this->parseFileIds($request->input('file_ids'));

        updateData('documents', ['id' => $id], [
            'file_id'         => json_encode($fileIds),
            'subject'         => $request->input('subject'),
            'description'     => $request->input('description'),
            'category_id'     => (int) $request->input('category_id'),
            'uploaded_by'     => Auth::id(),
            'user_id'         => $userId,
            'reminder_status' => $request->input('reminder_status'),
        ]);

        foreach ($fileIds as $fileId) {
            updateData('files', ['id' => $fileId, 'user_id' => $userId], [
                'issue_date'  => $request->input('issue_date_'.$fileId),
                'expiry_date' => $request->input('expiry_date_'.$fileId),
                'document_id' => $id,
            ]);
        }

        return redirect()->back()
            ->with(['flash_msg' => 'Data Updated Successfully', 'class' => 'alert alert-success']);
    }

    /**
     * Return the latest document of a category for an employee.
     *
     * @param Request $request
     *
     * @return string|\Illuminate\View\View
     */
    public function documentDetails(Request $request)
    {
        $categoryId = (int) $request->input('category_id');
        $userId = (int) $request->input('user_id');
        $documents = User::getDocuments($categoryId, $userId);

        if (empty($documents)) {
            return "No Document Found, Please upload from <a href='javascript:void(0)' class='uploadDocs' data-id='{$userId}'>here</a>";
        }

        $files = 'No File Attached';
        $category = getData('category');

        if (!empty($documents->file_id)) {
            $fileIds = json_decode($documents->file_id, true) ?: [];
            $files = User::getFiles($fileIds);
        }

        return view('usersmanagement.view-documents')->with([
            'documents' => $documents,
            'files'     => $files,
            'category'  => $category,
        ]);
    }

    /**
     * Toggle an employee status between ACTIVE and INACTIVE.
     *
     * @param Request $request
     *
     * @return string
     */
    public function changeStatus(Request $request)
    {
        $userId = (int) $request->input('user_id');
        $currentStatus = (string) $request->input('status');

        if ($userId === (int) Auth::id()) {
            abort(422, 'You cannot change your own status.');
        }

        $statusMap = [
            'ACTIVE'   => 'INACTIVE',
            'INACTIVE' => 'ACTIVE',
        ];

        if (!isset($statusMap[$currentStatus])) {
            abort(422, 'Unsupported status transition.');
        }

        $newStatus = $statusMap[$currentStatus];
        updateData('users', ['id' => $userId], ['status' => $newStatus]);

        return $newStatus;
    }

    /**
     * Add document category form.
     *
     * @return \Illuminate\View\View
     */
    public function category()
    {
        $category = getData('category');

        return view('usersmanagement.category', compact('category'));
    }

    /**
     * Store document category.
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

        insertData('category', [
            'name' => $request->input('name'),
            'slug' => $request->input('slug'),
        ]);

        Session::flash('flash_msg', 'Category Added Successfully');
        Session::flash('class', 'alert alert-success');

        return redirect()->back();
    }

    public function deleteCategory($category_id)
    {
        deleteData('category', ['id' => (int) $category_id]);

        Session::flash('flash_msg', 'Category Deleted Successfully');
        Session::flash('class', 'alert alert-success');

        return redirect()->back();
    }

    /**
     * Upload an employee profile picture.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function profilePicture(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'file'    => 'required|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        $user = User::findOrFail((int) $request->input('user_id'));
        $avatar = $request->file('file');
        $filename = 'avatar.'.strtolower($avatar->getClientOriginalExtension());
        $save_path = storage_path('users/id/'.$user->id.'/uploads/images/avatar/');
        $public_path = 'images/profile/'.$user->id.'/avatar/'.$filename;

        if (!is_dir($save_path)) {
            mkdir($save_path, 0755, true);
        }

        Image::make($avatar)->fit(300, 300)->save($save_path.$filename);

        $data = getData('profiles', ['user_id' => $user->id]);

        if (empty($data)) {
            insertData('profiles', ['user_id' => $user->id, 'avatar' => $public_path, 'avatar_status' => 1]);
        } else {
            updateData('profiles', ['user_id' => $user->id], ['avatar' => $public_path, 'avatar_status' => 1]);
        }

        return response()->json(['path' => $public_path], 200);
    }

    /**
     * Roles the current user is allowed to assign.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function assignableRoles()
    {
        $roles = Role::all();

        if (hasRole('admin')) {
            return $roles;
        }

        $blocked = ['admin'];

        return $roles->reject(function ($role) use ($blocked) {
            return in_array($role->slug, $blocked, true);
        })->values();
    }

    /**
     * Abort when a non-admin tries to grant the admin role.
     *
     * @param Role $role
     *
     * @return void
     */
    private function authorizeRoleAssignment(Role $role)
    {
        if ($role->slug === 'admin' && !hasRole('admin')) {
            abort(403, 'Only administrators can assign the admin role.');
        }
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
}
