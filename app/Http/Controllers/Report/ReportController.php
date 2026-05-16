<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\ChartOfAccount;
use App\Models\Payment;
use App\Models\SalesOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->endOfMonth()->toDateString());

        $invoices = Invoice::whereBetween('created_at', [$startDate, $endDate])->get();
        $totalRevenue = $invoices->whereIn('status', ['paid', 'partially_paid'])->sum('total');
        $totalOrders = SalesOrder::whereBetween('created_at', [$startDate, $endDate])->count();
        $payments = Payment::whereBetween('created_at', [$startDate, $endDate])->sum('amount');

        $monthlyData = Invoice::whereIn('status', ['paid', 'partially_paid'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'), DB::raw('SUM(total) as total'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('reports.sales', compact('invoices', 'totalRevenue', 'totalOrders', 'payments', 'monthlyData', 'startDate', 'endDate'));
    }

    public function inventory(Request $request)
    {
        $totalProducts = Product::count();
        $totalStock = Stock::sum('quantity');
        $lowStockItems = Stock::where('quantity', '<', 10)->with('product')->get();
        $stockByWarehouse = Stock::select('warehouse_id', DB::raw('SUM(quantity) as total'))
            ->with('warehouse')
            ->groupBy('warehouse_id')
            ->get();

        return view('reports.inventory', compact('totalProducts', 'totalStock', 'lowStockItems', 'stockByWarehouse'));
    }

    public function financial(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfYear()->toDateString());
        $endDate = $request->get('end_date', now()->endOfYear()->toDateString());

        $totalAssets = ChartOfAccount::where('type', 'asset')->sum('balance');
        $totalLiabilities = ChartOfAccount::where('type', 'liability')->sum('balance');
        $totalEquity = ChartOfAccount::where('type', 'equity')->sum('balance');
        $totalIncome = Invoice::whereIn('status', ['paid', 'partially_paid'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total');
        $totalExpenses = 0;

        $accounts = ChartOfAccount::where('status', 'active')->get();

        return view('reports.financial', compact(
            'totalAssets', 'totalLiabilities', 'totalEquity', 'totalIncome', 'totalExpenses',
            'accounts', 'startDate', 'endDate'
        ));
    }

    public function hr(Request $request)
    {
        $totalEmployees = Employee::count();
        $activeEmployees = Employee::where('status', 'active')->count();
        $departmentWise = Employee::select('department_id', DB::raw('COUNT(*) as total'))
            ->with('department')
            ->groupBy('department_id')
            ->get();

        return view('reports.hr', compact('totalEmployees', 'activeEmployees', 'departmentWise'));
    }

    public function attendance(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->endOfMonth()->toDateString());

        $attendances = Attendance::whereBetween('date', [$startDate, $endDate])
            ->with('employee.user')
            ->latest('date')
            ->get();

        $summary = Attendance::whereBetween('date', [$startDate, $endDate])
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('reports.attendance', compact('attendances', 'summary', 'startDate', 'endDate'));
    }
}
