<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\StockHistory;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        $admin = User::create([
            'name'              => 'Admin User',
            'email'             => 'admin@stockflow.com',
            'password'          => Hash::make('password'),
            'role'              => 'admin',
            'phone'             => '+1-555-0100',
            'email_verified_at' => now(),
        ]);

        $staff = User::create([
            'name'              => 'Staff User',
            'email'             => 'staff@stockflow.com',
            'password'          => Hash::make('password'),
            'role'              => 'staff',
            'phone'             => '+1-555-0101',
            'email_verified_at' => now(),
        ]);

        // Categories
        $catNames = ['Electronics', 'Clothing', 'Food & Beverages', 'Hardware', 'Office Supplies'];
        $categories = [];
        foreach ($catNames as $name) {
            $categories[] = Category::create(['name' => $name, 'description' => "All {$name} products"]);
        }

        // Suppliers
        $supplierData = [
            ['name' => 'TechSupply Inc.', 'contact_person' => 'John Doe', 'phone' => '+1-555-1001'],
            ['name' => 'Global Logistics Co.', 'contact_person' => 'Jane Smith', 'phone' => '+1-555-1002'],
        ];
        $suppliers = [];
        foreach ($supplierData as $data) {
            $suppliers[] = Supplier::create($data);
        }

        // Customers
        $customerData = [
            ['name' => 'Acme Corp', 'phone' => '+1-555-2001'],
            ['name' => 'RetailMax Store', 'phone' => '+1-555-2002'],
        ];
        foreach ($customerData as $data) {
            Customer::create($data);
        }

        // Products
        $products = [];
        $productData = [
            ['name' => 'Wireless Mouse', 'sku' => 'SKU-001', 'category_id' => 1, 'price' => 29.99, 'reorder_level' => 10, 'current_stock' => 150],
            ['name' => 'USB-C Hub', 'sku' => 'SKU-002', 'category_id' => 1, 'price' => 49.99, 'reorder_level' => 8, 'current_stock' => 3],
            ['name' => 'Mechanical Keyboard', 'sku' => 'SKU-003', 'category_id' => 1, 'price' => 89.99, 'reorder_level' => 5, 'current_stock' => 42],
            ['name' => 'Cotton T-Shirt', 'sku' => 'SKU-004', 'category_id' => 2, 'price' => 19.99, 'reorder_level' => 20, 'current_stock' => 200],
            ['name' => 'Denim Jacket', 'sku' => 'SKU-005', 'category_id' => 2, 'price' => 79.99, 'reorder_level' => 10, 'current_stock' => 5],
            ['name' => 'Running Shoes', 'sku' => 'SKU-006', 'category_id' => 2, 'price' => 129.99, 'reorder_level' => 10, 'current_stock' => 2],
            ['name' => 'Organic Coffee Beans', 'sku' => 'SKU-007', 'category_id' => 3, 'price' => 14.99, 'reorder_level' => 30, 'current_stock' => 85],
            ['name' => 'Green Tea Box', 'sku' => 'SKU-008', 'category_id' => 3, 'price' => 8.99, 'reorder_level' => 25, 'current_stock' => 120],
            ['name' => 'Almond Milk 1L', 'sku' => 'SKU-009', 'category_id' => 3, 'price' => 4.99, 'reorder_level' => 40, 'current_stock' => 60],
            ['name' => 'Steel Hammer', 'sku' => 'SKU-010', 'category_id' => 4, 'price' => 15.99, 'reorder_level' => 10, 'current_stock' => 35],
            ['name' => 'Power Drill', 'sku' => 'SKU-011', 'category_id' => 4, 'price' => 89.99, 'reorder_level' => 5, 'current_stock' => 1],
            ['name' => 'Measuring Tape', 'sku' => 'SKU-012', 'category_id' => 4, 'price' => 7.99, 'reorder_level' => 20, 'current_stock' => 50],
            ['name' => 'A4 Paper Ream', 'sku' => 'SKU-013', 'category_id' => 5, 'price' => 6.99, 'reorder_level' => 50, 'current_stock' => 300],
            ['name' => 'Stapler', 'sku' => 'SKU-014', 'category_id' => 5, 'price' => 5.99, 'reorder_level' => 15, 'current_stock' => 25],
            ['name' => 'Desk Lamp', 'sku' => 'SKU-015', 'category_id' => 5, 'price' => 34.99, 'reorder_level' => 10, 'current_stock' => 18],
            ['name' => 'Bluetooth Speaker', 'sku' => 'SKU-016', 'category_id' => 1, 'price' => 59.99, 'reorder_level' => 8, 'current_stock' => 0],
            ['name' => 'LED Monitor 24"', 'sku' => 'SKU-017', 'category_id' => 1, 'price' => 249.99, 'reorder_level' => 3, 'current_stock' => 7],
            ['name' => 'Winter Gloves', 'sku' => 'SKU-018', 'category_id' => 2, 'price' => 24.99, 'reorder_level' => 15, 'current_stock' => 45],
            ['name' => 'Protein Bars (Pack)', 'sku' => 'SKU-019', 'category_id' => 3, 'price' => 12.99, 'reorder_level' => 30, 'current_stock' => 75],
            ['name' => 'Screwdriver Set', 'sku' => 'SKU-020', 'category_id' => 4, 'price' => 22.99, 'reorder_level' => 10, 'current_stock' => 30],
        ];

        foreach ($productData as $data) {
            $data['barcode'] = 'BAR-' . strtoupper(Str::random(10));
            $data['unit'] = 'pcs';
            $data['description'] = "High-quality {$data['name']}.";
            $products[] = Product::create($data);
        }

        // Transactions
        $txTypes = [
            ['type' => 'inbound', 'supplier_id' => 1, 'customer_id' => null, 'items' => [[1, 50, 25.00], [3, 20, 75.00], [7, 100, 12.00]]],
            ['type' => 'outbound', 'supplier_id' => null, 'customer_id' => 1, 'items' => [[1, 10, 29.99], [2, 5, 49.99], [13, 50, 6.99]]],
            ['type' => 'inbound', 'supplier_id' => 2, 'customer_id' => null, 'items' => [[4, 200, 15.00], [5, 50, 60.00], [8, 150, 6.50]]],
            ['type' => 'outbound', 'supplier_id' => null, 'customer_id' => 2, 'items' => [[7, 30, 14.99], [9, 20, 4.99], [14, 15, 5.99]]],
            ['type' => 'inbound', 'supplier_id' => 1, 'customer_id' => null, 'items' => [[10, 50, 12.00], [11, 10, 75.00], [12, 100, 5.00]]],
            ['type' => 'adjustment', 'supplier_id' => null, 'customer_id' => null, 'items' => [[6, 5, 129.99]]],
            ['type' => 'outbound', 'supplier_id' => null, 'customer_id' => 1, 'items' => [[3, 5, 89.99], [17, 2, 249.99]]],
            ['type' => 'inbound', 'supplier_id' => 2, 'customer_id' => null, 'items' => [[15, 30, 28.00], [18, 60, 18.00], [19, 100, 9.00]]],
            ['type' => 'outbound', 'supplier_id' => null, 'customer_id' => 2, 'items' => [[13, 100, 6.99], [20, 10, 22.99]]],
            ['type' => 'inbound', 'supplier_id' => 1, 'customer_id' => null, 'items' => [[16, 25, 45.00], [2, 20, 35.00]]],
        ];

        foreach ($txTypes as $i => $txData) {
            $prefix = $txData['type'] === 'inbound' ? 'GRN' : ($txData['type'] === 'outbound' ? 'SHP' : 'ADJ');
            $status = $i < 7 ? 'completed' : 'draft';

            $tx = Transaction::create([
                'type'          => $txData['type'],
                'reference_no'  => $prefix . '-' . strtoupper(Str::random(8)),
                'user_id'       => $i % 2 === 0 ? $admin->id : $staff->id,
                'supplier_id'   => $txData['supplier_id'],
                'customer_id'   => $txData['customer_id'],
                'status'        => $status,
                'notes'         => "Demo {$txData['type']} transaction #" . ($i + 1),
            ]);

            foreach ($txData['items'] as $itemData) {
                $product = $products[$itemData[0] - 1];
                $qty = $itemData[1];
                $price = $itemData[2];

                $tx->items()->create([
                    'product_id'  => $product->id,
                    'quantity'    => $qty,
                    'unit_price'  => $price,
                    'total_price' => $qty * $price,
                ]);

                if ($status === 'completed') {
                    $prev = $product->current_stock;
                    $change = $txData['type'] === 'inbound' ? $qty : ($txData['type'] === 'outbound' ? -$qty : 0);
                    $new = $prev + $change;

                    $product->update(['current_stock' => max(0, $new)]);

                    StockHistory::create([
                        'product_id'      => $product->id,
                        'user_id'         => $admin->id,
                        'quantity_change' => $change,
                        'previous_stock'  => $prev,
                        'new_stock'       => max(0, $new),
                        'reason'          => "{$txData['type']}: {$tx->reference_no}",
                    ]);
                }
            }
        }
    }
}
