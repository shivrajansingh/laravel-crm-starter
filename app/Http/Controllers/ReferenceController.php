<?php

namespace App\Http\Controllers;

use App\Models\Performance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ReferenceController extends Controller
{
    /**
     * Columns that may be written to reference.
     *
     * @var array
     */
    protected $fields = [
        'date', 'post_applied_for', 'referees_name', 'company_name', 'position',
        'phone', 'email', 'reference_check_conducted_by', 'date2',
        'are_you_prepared_to_provide_a_reference', 'call_back_proceed',
        'permission_to_proceed', 'how_long_have_you_known_him',
        'nature_of_relationship', 'in_what_capacity_is',
        'what_were_the_dates_of_their_employment', 'what_duties_and_responsibilities_does',
        'what_was_the_applicants_reason_for_leaving',
        'how_would_you_describe_the_applicants_overall_work_performance',
        'what_would_you_say_are_the_applicants_strengths',
        'what_would_you_say_are_the_applicants_development_area',
        'have_you_had_any_concerns_with_their_performance',
        'can_you_comment_on_the_applicants', 'would_you_reemploy_the_applicant',
        'do_you_have_any_final_comments',
    ];

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Reference checks overview (administrators only).
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (!hasRole('admin')) {
            return response()->view('errors.403', [], 403);
        }

        $data = getData('reference');

        return view('reference.index')->with(['data' => $data]);
    }

    /**
     * Show the reference check form.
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

        return view('reference.create')->with(['users' => $users]);
    }

    /**
     * Store a reference check.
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
        $data['name'] = trim($users[0]->first_name.' '.$users[0]->last_name);

        insertData('reference', $data);

        return redirect()
            ->back()
            ->with(['flash_msg' => 'Record Added Successfully', 'class' => 'alert alert-success']);
    }

    /**
     * View a reference check.
     *
     * @param string $id base64 encoded record id
     *
     * @return \Illuminate\Http\Response
     */
    public function view($id)
    {
        $id = (int) base64_decode($id, true);
        $data = getData('reference', ['id' => $id]);

        if (empty($data)) {
            abort(404);
        }

        if (!$this->isManager() && (int) $data[0]->user_id !== (int) Auth::id()) {
            return response()->view('errors.403', [], 403);
        }

        return view('reference.view')->with(['data' => $data]);
    }

    /**
     * Delete a reference check (administrators only).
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
        deleteData('reference', ['id' => $id]);

        return redirect()
            ->back()
            ->with(['flash_msg' => 'Record Deleted Successfully', 'class' => 'alert alert-success']);
    }

    /**
     * Delete multiple reference checks (administrators only).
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
            deleteData('reference', ['id' => (int) base64_decode($id, true) ?: (int) $id]);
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
    public function referenceDetails(Request $request)
    {
        $userId = (int) $request->input('user_id');

        if (!$this->isManager() && $userId !== (int) Auth::id()) {
            return response()->view('errors.403', [], 403);
        }

        $data = getData('reference', ['user_id' => $userId]);

        if (empty($data)) {
            $url = e(url('/reference/create?user='.$userId));

            return "<p>No Data Found, Please add by <a href='{$url}' target='_blank'>Clicking Here</a></p>";
        }

        return view('reference.ajax_details')->with(['data' => $data, 'user_id' => $userId]);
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
