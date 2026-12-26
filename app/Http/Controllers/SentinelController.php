<?php

namespace App\Http\Controllers;

use App\Models\Sentinel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SentinelController extends Controller
{
    protected $sentinel;

    public function __construct()
    {
        $this->middleware('auth');
        $this->sentinel = new Sentinel();
    }

    public function index()
    {
        $data = Sentinel::getSentinelRecords();
        $category = getData('category');

        return view('sentinel.index')->with(['sentinel' => $data, 'category' => $category]);
    }

    /**
     * Save reminder settings for document categories (administrators only).
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function saveSetting(Request $request)
    {
        if (!hasRole('admin')) {
            abort(403);
        }

        $frequencyRules = 'nullable|in:15min,daily,weekly,monthly,oneoff';
        $category = getData('category');

        foreach ($category as $cat) {
            $validator = Validator::make($request->all(), [
                'frequency_'.$cat->id => $frequencyRules,
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            updateData('category', ['id' => $cat->id], [
                'reminder'  => $request->input('reminder_'.$cat->id) ? 1 : 0,
                'frequency' => $request->input('frequency_'.$cat->id),
            ]);
        }

        return redirect()->back()
            ->with(['flash_msg' => 'Reminder Setting Saved Successfully', 'class' => 'alert alert-success']);
    }

    public function deleteSentinel(Request $request)
    {
        if (!hasRole('admin')) {
            abort(403);
        }

        $ids = array_values(array_filter(array_map('intval', (array) $request->input('ids', []))));
        deleteByWhereIn('sentinel', 'id', $ids);

        return 'Sentinel Deleted Successfully';
    }

    public function deleteClientSentinel(Request $request)
    {
        if (!hasRole('admin')) {
            abort(403);
        }

        $ids = array_values(array_filter(array_map('intval', (array) $request->input('ids', []))));
        deleteByWhereIn('client_sentinel', 'id', $ids);

        return 'Sentinel Deleted Successfully';
    }
}
