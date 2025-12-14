<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnalyticsWebController extends Controller
{
    public function index()
    {
        return view('analytics.index');
    }
}
