<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index()
    {
        $user = Auth::user();
        $stats = $this->dashboardService->getStats();
        $recentInvoices = $this->dashboardService->getRecentInvoices();
        $recentActivities = $this->dashboardService->getRecentActivities();
        $topCustomers = $this->dashboardService->getTopCustomers();
        $salesChartData = $this->dashboardService->getSalesChartData();
        $expenseChartData = $this->dashboardService->getExpenseChartData();

        return view('dashboard.index', compact(
            'user', 'stats', 'recentInvoices', 'recentActivities',
            'topCustomers', 'salesChartData', 'expenseChartData'
        ));
    }
}
