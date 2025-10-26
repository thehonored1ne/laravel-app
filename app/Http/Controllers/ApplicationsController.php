<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ApplicationsController extends Controller
{
    public function mainIndex()
    {
        return view('layouts.app');
    }

    public function showDashboard()
    {
        return view('dashboard.dashboard');
    }

    public function showApplication()
    {
        return view('applications.index');
    }

    public function storeApplication(Request $request)
    {
        // For now, just dump the request data
        dd($request);

        // In a real application, you would validate and save the data here this is your task.
    }
}
