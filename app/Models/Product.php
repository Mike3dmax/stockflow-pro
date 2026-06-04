<?php

namespace App\Models;

class Product
{
    public static function isLowStock(int $currentStock, int $reorderLevel): bool
    {
        return $currentStock <= $reorderLevel;
    }
}
