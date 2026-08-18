<?php

namespace App\Http\Controllers;

use App\Models\StockHistory;

use Illuminate\Http\Request;

class StockHistoryController extends Controller
{
    




public function index()
    {
        $histories = StockHistory::with('product')->latest()->get();

        return view('inventory.history', compact('histories'));
    }





}
