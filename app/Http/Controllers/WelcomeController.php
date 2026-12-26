<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class WelcomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function welcome()
    {
        $stats = [
            'clients'   => DB::table('form_data')->where('status', '!=', 'DELETED')->count(),
            'employees' => User::count(),
            'reminders' => DB::table('crondata')->where('status', 'not_sent')->count(),
            'sentinel'  => DB::table('sentinel')->count(),
        ];

        return view('home', compact('stats'));
    }
}
