<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Product;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $query = Invoice::query();

        if ($request->from) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->to) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $invoices = $query->with('customer')->get();

        return response()->json([
            'total_revenue' => $invoices->whereIn('status', ['paid', 'partially_paid'])->sum('total'),
            'total_invoices' => $invoices->count(),
            'paid_invoices' => $invoices->where('status', 'paid')->count(),
            'pending_invoices' => $invoices->whereIn('status', ['draft', 'sent', 'overdue'])->count(),
            'invoices' => $invoices,
        ]);
    }

    public function inventory()
    {
        $products = Product::with(['category', 'stocks.warehouse'])->get();
        $lowStock = $products->filter(function ($p) {
            return $p->stocks->sum('quantity') < 10;
        });

        return response()->json([
            'total_products' => $products->count(),
            'low_stock_count' => $lowStock->count(),
            'low_stock_products' => $lowStock->values(),
            'products' => $products,
        ]);
    }
}
