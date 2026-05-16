<?php

namespace App\Services;

use App\Models\PurchaseRequest;
use App\Models\PurchaseOrder;
use App\Models\Supplier;

class PurchaseService extends BaseService
{
    public function __construct()
    {
        parent::__construct(new PurchaseOrder());
    }

    public function getAllPurchaseRequests()
    {
        return PurchaseRequest::with('requestor')->latest()->paginate(15);
    }

    public function getAllPurchaseOrders()
    {
        return PurchaseOrder::with(['supplier', 'createdBy'])->latest()->paginate(15);
    }

    public function createPurchaseOrder(array $data): PurchaseOrder
    {
        return PurchaseOrder::create($data);
    }

    public function getSupplierDropdown(): array
    {
        return Supplier::pluck('name', 'id')->toArray();
    }

    public function getPurchaseRequestDropdown(): array
    {
        return PurchaseRequest::pluck('request_number', 'id')->toArray();
    }
}
