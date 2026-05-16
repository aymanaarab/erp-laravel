<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Product;
use App\Models\Employee;
use App\Models\Customer;
use App\Models\ActivityLog;
use App\Models\Stock;
use App\Models\SalesOrder;
use App\Models\Payment;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getStats(): array
    {
        $totalRevenue = Invoice::whereIn('status', ['paid', 'partially_paid'])->sum('total');
        $totalExpenses = 0; // Will be from accounting
        $totalProducts = Product::count();
        $totalOrders = SalesOrder::count();
        $totalCustomers = Customer::count();
        $totalSuppliers = Supplier::count();
        $totalEmployees = Employee::where('status', 'active')->count();
        $pendingInvoices = Invoice::whereIn('status', ['draft', 'sent', 'overdue'])->count();
        $lowStockProducts = Stock::where('quantity', '<', 10)->with('product')->get();

        return compact(
            'totalRevenue', 'totalExpenses', 'totalProducts', 'totalOrders',
            'totalCustomers', 'totalSuppliers', 'totalEmployees',
            'pendingInvoices', 'lowStockProducts'
        );
    }

    public function getRecentInvoices(int $limit = 5)
    {
        return Invoice::with('customer')->latest()->take($limit)->get();
    }

    public function getRecentActivities(int $limit = 10)
    {
        return ActivityLog::with('user')->latest()->take($limit)->get();
    }

    public function getTopCustomers(int $limit = 5)
    {
        return Customer::withCount('invoices')
            ->having('invoices_count', '>', 0)
            ->orderBy('invoices_count', 'desc')
            ->take($limit)
            ->get();
    }

    public function getMonthlyRevenue(int $months = 6)
    {
        return Invoice::whereIn('status', ['paid', 'partially_paid'])
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->take($months)
            ->get();
    }

    public function getSalesChartData(): array
    {
        $data = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $revenue = Invoice::whereIn('status', ['paid', 'partially_paid'])
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('total');
            $data['labels'][] = $month->format('M Y');
            $data['revenue'][] = (float) $revenue;
        }
        return $data;
    }

    public function getExpenseChartData(): array
    {
        $data = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $expenses = 0; // Will come from accounting module
            $data['labels'][] = $month->format('M Y');
            $data['expenses'][] = (float) $expenses;
        }
        return $data;
    }
}
