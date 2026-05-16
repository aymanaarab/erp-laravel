<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        $stats = [
            'total_revenue' => 0,
            'total_expenses' => 0,
            'total_products' => 0,
            'total_orders' => 0,
        ];

        return view('dashboard.index', compact('user', 'stats'));
    }
}
