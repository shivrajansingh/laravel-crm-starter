<?php

namespace App\Http\Controllers;

use App\Models\Performance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PerformanceController extends Controller
{
    /**
     * Columns that may be written to performance_records.
     *
     * @var array
     */
    protected $fields = [
        'employee_name', 'date_of_review', 'position', 'date_of_last_review',
        'has_position_description', 'do_you_carry_out', 'have_you_experienced',
        'list_what_you_consider', 'describe_contributions', 'describe_any_changes',
        'list_of_coaching', 'list_any_traning', 'professional_development',
        'other_comments',
    ];

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Performance reports overview (administrators only).
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (!hasRole('admin')) {
            return response()->view('errors.403', [], 403);
        }

        $data = getData('performance_records');

        return view('performance.index')->with(['data' => $data]);
    }

    /**
     * Show the performance review form.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $userId = Auth::id();
        $targetId = request()->has('user') ? (int) request('user') : null;

        if ($this->isManager()) {
            $users = $targetId !== null
                ? Performance::getAllCarer(['users.id' => $targetId])
                : Performance::getAllCarer();
        } else {
            $users = Performance::getAllCarer(['users.id' => $userId]);
        }

        if (empty($users) && !$this->isManager()) {
            return response()->view('errors.403', [], 403);
        }

        return view('performance.create')->with(['users' => $users]);
    }

    /**
     * Store a performance review.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:users,id',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $userId = (int) $request->input('user_id');

        if (!$this->isManager() && $userId !== (int) Auth::id()) {
            return response()->view('errors.403', [], 403);
        }

        $data = $request->only($this->fields);
        $data['user_id'] = $userId;
        $data['revised_by'] = Auth::id();

        $users = getData('users', ['id' => $userId]);
        $data['employee_name'] = trim($users[0]->first_name.' '.$users[0]->last_name);

        insertData('performance_records', $data);

        return redirect()
            ->back()
            ->with(['flash_msg' => 'Record Added Successfully', 'class' => 'alert alert-success']);
    }

    /**
     * View a performance review.
     *
     * @param string $id base64 encoded record id
     *
     * @return \Illuminate\Http\Response
     */
    public function view($id)
    {
        $id = (int) base64_decode($id, true);
        $data = getData('performance_records', ['id' => $id]);

        if (empty($data)) {
            abort(404);
        }

        if (!$this->isManager() && (int) $data[0]->user_id !== (int) Auth::id()) {
            return response()->view('errors.403', [], 403);
        }

        return view('performance.view')->with(['data' => $data]);
    }

    /**
     * Delete a performance review (administrators only).
     *
     * @param string $id base64 encoded record id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        if (!hasRole('admin')) {
            return response()->view('errors.403', [], 403);
        }

        $id = (int) base64_decode($id, true);
        deleteData('performance_records', ['id' => $id]);

        return redirect()
            ->back()
            ->with(['flash_msg' => 'Record Deleted Successfully', 'class' => 'alert alert-success']);
    }

    /**
     * Delete multiple performance reviews (administrators only).
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function bulkDelete(Request $request)
    {
        if (!hasRole('admin')) {
            return response()->view('errors.403', [], 403);
        }

        foreach ($this->parseIds($request->input('ids')) as $id) {
            deleteData('performance_records', ['id' => (int) base64_decode($id, true) ?: (int) $id]);
        }

        return redirect()
            ->back()
            ->with(['flash_msg' => 'Record Deleted Successfully', 'class' => 'alert alert-success']);
    }

    /**
     * AJAX details for the employee profile page.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function performanceDetails(Request $request)
    {
        $userId = (int) $request->input('user_id');

        if (!$this->isManager() && $userId !== (int) Auth::id()) {
            return response()->view('errors.403', [], 403);
        }

        $data = getData('performance_records', ['user_id' => $userId]);

        if (empty($data)) {
            $url = e(url('/performance/create?user='.$userId));

            return "<p>No Data Found, Please add by <a href='{$url}' target='_blank'>Clicking Here</a></p>";
        }

        return view('performance.ajax_details')->with(['data' => $data, 'user_id' => $userId]);
    }

    /**
     * @return bool
     */
    private function isManager()
    {
        return hasRole('admin') || hasRole('staff');
    }

    /**
     * @param mixed $ids
     *
     * @return array
     */
    private function parseIds($ids)
    {
        if (is_array($ids)) {
            return $ids;
        }

        return array_filter(explode(',', (string) $ids));
    }
}
