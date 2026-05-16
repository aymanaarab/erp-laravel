<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use App\Services\PurchaseService;
use Illuminate\Http\Request;

class PurchaseRequestController extends Controller
{
    protected PurchaseService $purchaseService;

    public function __construct(PurchaseService $purchaseService)
    {
        $this->purchaseService = $purchaseService;
    }

    public function index(Request $request)
    {
        $requests = $this->purchaseService->getAllPurchaseRequests();
        return view('purchase.requests.index', compact('requests'));
    }

    public function create()
    {
        return view('purchase.requests.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'requestor_id' => 'required|exists:users,id',
            'request_number' => 'required|string|unique:purchase_requests,request_number|max:50',
            'status' => 'required|in:pending,approved,rejected,cancelled',
            'requested_date' => 'required|date',
        ]);

        $purchaseRequest = $this->purchaseService->create($validated);
        $this->logActivity('created', 'purchase_requests', $purchaseRequest->id, null, $validated);

        return redirect()->route('purchase-requests.index')->with('success', 'Purchase request created successfully.');
    }

    public function show(int $id)
    {
        $purchaseRequest = $this->purchaseService->findById($id);
        return view('purchase.requests.show', compact('purchaseRequest'));
    }
}
