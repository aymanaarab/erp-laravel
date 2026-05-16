<?php

namespace App\Services;

use App\Models\Quotation;
use App\Models\SalesOrder;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\SalesReturn;
use App\Models\Customer;
use Barryvdh\DomPDF\Facade\Pdf;

class SalesService extends BaseService
{
    public function __construct()
    {
        parent::__construct(new Invoice());
    }

    // Quotation methods
    public function getAllQuotations()
    {
        return Quotation::with(['customer', 'createdBy'])->latest()->paginate(15);
    }

    // Sales Order methods
    public function getAllSalesOrders()
    {
        return SalesOrder::with('customer')->latest()->paginate(15);
    }

    public function createSalesOrder(array $data): SalesOrder
    {
        return SalesOrder::create($data);
    }

    // Invoice methods
    public function getAllInvoices()
    {
        return Invoice::with('customer')->latest()->paginate(15);
    }

    public function createInvoice(array $data): Invoice
    {
        return Invoice::create($data);
    }

    public function generateInvoicePdf(Invoice $invoice)
    {
        return Pdf::loadView('sales.invoices.pdf', compact('invoice'));
    }

    // Payment methods
    public function getAllPayments()
    {
        return Payment::with('invoice.customer')->latest()->paginate(15);
    }

    public function createPayment(array $data): Payment
    {
        return Payment::create($data);
    }

    // Sales Return methods
    public function getAllSalesReturns()
    {
        return SalesReturn::with('invoice.customer')->latest()->paginate(15);
    }

    public function createSalesReturn(array $data): SalesReturn
    {
        return SalesReturn::create($data);
    }

    // Customer dropdown
    public function getCustomerDropdown(): array
    {
        return Customer::pluck('name', 'id')->toArray();
    }

    // Invoice dropdown
    public function getInvoiceDropdown(): array
    {
        return Invoice::pluck('invoice_number', 'id')->toArray();
    }
}
