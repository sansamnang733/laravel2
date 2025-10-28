<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Note: no middleware used.
    public function index(Request $request)
    {
        // Manual check for logged-in user
        // if (! $request->session()->has('user_id')) {
        //     // not logged in -> redirect to login
        //     return redirect()->route('login.form')->with('error', 'Please login first.');
        // }

        $name = $request->session()->get('user_name');

        // render dashboard view (pass session name or whatever)
        return view('dashboards.AdminDashboard', compact('name'));
    }
}
