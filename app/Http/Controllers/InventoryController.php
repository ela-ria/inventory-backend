<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function trainingData()
    {
        $data = [
            ['stock' => 20, 'avgSales' => 50, 'leadTime' => 3, 'reorderStatus' => 0],
            ['stock' => 5,  'avgSales' => 30, 'leadTime' => 5, 'reorderStatus' => 1],
            ['stock' => 15, 'avgSales' => 40, 'leadTime' => 4, 'reorderStatus' => 0],
            ['stock' => 8,  'avgSales' => 60, 'leadTime' => 2, 'reorderStatus' => 1],
            ['stock' => 2,  'avgSales' => 80, 'leadTime' => 7, 'reorderStatus' => 1],
            ['stock' => 25, 'avgSales' => 20, 'leadTime' => 1, 'reorderStatus' => 0],
            ['stock' => 12, 'avgSales' => 55, 'leadTime' => 4, 'reorderStatus' => 1],
            ['stock' => 30, 'avgSales' => 15, 'leadTime' => 2, 'reorderStatus' => 0],
            ['stock' => 4,  'avgSales' => 65, 'leadTime' => 6, 'reorderStatus' => 1],
            ['stock' => 18, 'avgSales' => 35, 'leadTime' => 3, 'reorderStatus' => 0],
        ];

        return response()->json($data);
    }

    public function predictList()
    {
        $data = [
            ['stock' => 10, 'avgSales' => 45, 'leadTime' => 3],
            ['stock' => 3,  'avgSales' => 70, 'leadTime' => 6],
            ['stock' => 20, 'avgSales' => 20, 'leadTime' => 2],
            ['stock' => 6,  'avgSales' => 50, 'leadTime' => 5],
        ];

        return response()->json($data);
    }
}