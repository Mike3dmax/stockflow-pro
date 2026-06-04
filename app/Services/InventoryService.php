<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InventoryService
{
    public function adjustStock(int $productId, int $quantityChange, int $userId, ?string $reason = null): void
    {
        DB::transaction(function () use ($productId, $quantityChange, $userId, $reason) {
            $product = DB::table('products')->where('id', $productId)->lockForUpdate()->first();

            if (!$product) {
                throw new \RuntimeException("Product not found.");
            }

            $previousStock = $product->current_stock;
            $newStock = $previousStock + $quantityChange;

            if ($newStock < 0) {
                throw new \RuntimeException("Insufficient stock for product: {$product->sku}");
            }

            DB::table('products')->where('id', $productId)->update(['current_stock' => $newStock]);

            DB::table('stock_history')->insert([
                'product_id'      => $productId,
                'user_id'         => $userId,
                'quantity_change' => $quantityChange,
                'previous_stock'  => $previousStock,
                'new_stock'       => $newStock,
                'reason'          => $reason,
            ]);
        });
    }

    public function processInbound(int $transactionId, int $userId): void
    {
        DB::transaction(function () use ($transactionId, $userId) {
            $transaction = DB::table('transactions')->where('id', $transactionId)->first();
            $items = DB::table('transaction_items')->where('transaction_id', $transactionId)->get();

            foreach ($items as $item) {
                $this->adjustStock(
                    $item->product_id,
                    $item->quantity,
                    $userId,
                    "Inbound: {$transaction->reference_no}"
                );
            }
            DB::table('transactions')->where('id', $transactionId)->update(['status' => 'completed']);
        });
    }

    public function processOutbound(int $transactionId, int $userId): void
    {
        DB::transaction(function () use ($transactionId, $userId) {
            $transaction = DB::table('transactions')->where('id', $transactionId)->first();
            $items = DB::table('transaction_items')->where('transaction_id', $transactionId)->get();

            foreach ($items as $item) {
                $this->adjustStock(
                    $item->product_id,
                    -$item->quantity,
                    $userId,
                    "Outbound: {$transaction->reference_no}"
                );
            }
            DB::table('transactions')->where('id', $transactionId)->update(['status' => 'completed']);
        });
    }

    public static function generateReference(string $prefix = 'TXN'): string
    {
        return $prefix . '-' . strtoupper(Str::random(8));
    }
}
