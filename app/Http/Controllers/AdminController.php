<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        // Simple dashboard analytics
        $stats = [
            'total_users' => User::count(),
            'total_sales' => '$45,280',
            'active_orders' => 124,
            'new_messages' => 12,
        ];

        return view('admin.index', compact('stats'));
    }
}
