<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MenuController extends Controller
{
    private $apiBase = 'http://localhost:3000/api';

    public function index()
    {
        try {
            $response = Http::get("{$this->apiBase}/products");
            $products = $response->successful() ? $response->json() : [];
        } catch (\Exception $e) {
            $products = [];
        }
        return view('menu.index', compact('products'));
    }

    public function order(Request $request)
    {
        $request->validate([
            'table_number' => 'required|integer|min:1',
            'items'        => 'required|string',
            'total_price'  => 'required|numeric',
        ]);

        $items = json_decode($request->items, true);
        if (!$items || !is_array($items)) {
            return back()->with('error', 'Invalid cart data.');
        }

        try {
            $response = Http::post("{$this->apiBase}/orders", [
                'table_number' => (int) $request->table_number,
                'items'        => $items,
                'total_price'  => (float) $request->total_price,
            ]);

            if ($response->successful()) {
                return back()->with('success', 'Order sent to kitchen! Table ' . $request->table_number);
            }
            return back()->with('error', 'Failed to send order: ' . $response->body());
        } catch (\Exception $e) {
            return back()->with('error', 'Could not reach API: ' . $e->getMessage());
        }
    }
}
