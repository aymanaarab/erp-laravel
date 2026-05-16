<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Brand;
use App\Models\Unit;
use App\Models\Warehouse;
use App\Models\Product;
use App\Models\Stock;
use App\Models\StockTransfer;

class InventoryService extends BaseService
{
    public function __construct()
    {
        parent::__construct(new Product());
    }

    // Category methods
    public function getAllCategories()
    {
        return Category::paginate(15);
    }

    public function findCategoryById(int $id): Category
    {
        return Category::findOrFail($id);
    }

    public function createCategory(array $data): Category
    {
        return Category::create($data);
    }

    public function updateCategory(int $id, array $data): Category
    {
        $cat = Category::findOrFail($id);
        $cat->update($data);
        return $cat;
    }

    public function deleteCategory(int $id): bool
    {
        return Category::findOrFail($id)->delete();
    }

    public function getCategoryDropdown(): array
    {
        return Category::pluck('name', 'id')->toArray();
    }

    // Brand methods
    public function getAllBrands()
    {
        return Brand::paginate(15);
    }

    public function findBrandById(int $id): Brand
    {
        return Brand::findOrFail($id);
    }

    public function createBrand(array $data): Brand
    {
        return Brand::create($data);
    }

    public function updateBrand(int $id, array $data): Brand
    {
        $brand = Brand::findOrFail($id);
        $brand->update($data);
        return $brand;
    }

    public function deleteBrand(int $id): bool
    {
        return Brand::findOrFail($id)->delete();
    }

    public function getBrandDropdown(): array
    {
        return Brand::pluck('name', 'id')->toArray();
    }

    // Unit methods
    public function getAllUnits()
    {
        return Unit::paginate(15);
    }

    public function findUnitById(int $id): Unit
    {
        return Unit::findOrFail($id);
    }

    public function createUnit(array $data): Unit
    {
        return Unit::create($data);
    }

    public function updateUnit(int $id, array $data): Unit
    {
        $unit = Unit::findOrFail($id);
        $unit->update($data);
        return $unit;
    }

    public function deleteUnit(int $id): bool
    {
        return Unit::findOrFail($id)->delete();
    }

    public function getUnitDropdown(): array
    {
        return Unit::pluck('name', 'id')->toArray();
    }

    // Warehouse methods
    public function getAllWarehouses()
    {
        return Warehouse::paginate(15);
    }

    public function findWarehouseById(int $id): Warehouse
    {
        return Warehouse::findOrFail($id);
    }

    public function createWarehouse(array $data): Warehouse
    {
        return Warehouse::create($data);
    }

    public function updateWarehouse(int $id, array $data): Warehouse
    {
        $wh = Warehouse::findOrFail($id);
        $wh->update($data);
        return $wh;
    }

    public function deleteWarehouse(int $id): bool
    {
        return Warehouse::findOrFail($id)->delete();
    }

    public function getWarehouseDropdown(): array
    {
        return Warehouse::pluck('name', 'id')->toArray();
    }

    // Product methods
    public function createProduct(array $data): Product
    {
        return Product::create($data);
    }

    public function getProductDropdown(): array
    {
        return Product::pluck('name', 'id')->toArray();
    }

    // Stock methods
    public function getAllStocks()
    {
        return Stock::with(['product', 'warehouse'])->paginate(15);
    }

    public function adjustStock(array $data): Stock
    {
        $stock = Stock::where('product_id', $data['product_id'])
            ->where('warehouse_id', $data['warehouse_id'])
            ->first();

        if (!$stock) {
            $stock = Stock::create([
                'product_id' => $data['product_id'],
                'warehouse_id' => $data['warehouse_id'],
                'quantity' => 0,
            ]);
        }

        switch ($data['type']) {
            case 'add':
                $stock->increment('quantity', $data['quantity']);
                break;
            case 'subtract':
                $stock->decrement('quantity', $data['quantity']);
                break;
            case 'set':
                $stock->update(['quantity' => $data['quantity']]);
                break;
        }

        return $stock->fresh();
    }

    // Stock Transfer methods
    public function getAllStockTransfers()
    {
        return StockTransfer::with(['product', 'fromWarehouse', 'toWarehouse'])->latest()->paginate(15);
    }

    public function createStockTransfer(array $data): StockTransfer
    {
        return StockTransfer::create($data);
    }
}
