<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        if(auth()->user()->role == 'admin')
        {
            return view('dashboard.admin');
        }

        elseif(auth()->user()->role == 'seller')
        {
            return view('dashboard.seller');
        }

        else
        {
            return view('dashboard.customer');
        }
    }
}