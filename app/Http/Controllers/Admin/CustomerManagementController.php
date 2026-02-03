<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class CustomerManagementController extends Controller
{
    public function index()
    {
        return view('admin.customers.index', [
            'customers' => User::latest()->get(),
        ]);
    }
}
