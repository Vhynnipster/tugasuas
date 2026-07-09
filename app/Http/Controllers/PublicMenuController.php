<?php

namespace App\Http\Controllers;

use App\Models\CafeTable;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class PublicMenuController extends Controller
{
    public function showMenu($identifier)
    {
        $table = CafeTable::where('identifier', $identifier)->first();
        
        if (!$table) {
            abort(404, 'Tautan QR Code Meja tidak valid.');
        }

        $cafe = $table->cafe;
        
        if (!$cafe) {
            abort(404, 'Cafe tidak ditemukan.');
        }

        $menus = $cafe->menus()
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return view('public.menu', compact('cafe', 'table', 'menus'));
    }

    public function storeOrder(Request $request, $identifier)
    {
        $table = CafeTable::where('identifier', $identifier)->first();
        if (!$table) {
            return response()->json(['success' => false, 'message' => 'Meja tidak ditemukan.'], 404);
        }

        $cafe = $table->cafe;
        if (!$cafe) {
            return response()->json(['success' => false, 'message' => 'Cafe tidak ditemukan.'], 404);
        }

        $request->validate([
            'items' => 'required|array',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $totalPrice = 0;
        $orderItemsData = [];

        foreach ($request->items as $item) {
            $menu = $cafe->menus()->where('id', $item['menu_id'])->first();
            if (!$menu || !$menu->is_available) {
                return response()->json(['success' => false, 'message' => 'Salah satu menu tidak tersedia.'], 422);
            }
            
            $subtotal = $menu->price * $item['quantity'];
            $totalPrice += $subtotal;

            $orderItemsData[] = [
                'menu_id' => $menu->id,
                'quantity' => $item['quantity'],
                'price' => $menu->price,
            ];
        }

        if (empty($orderItemsData)) {
            return response()->json(['success' => false, 'message' => 'Pesanan kosong.'], 422);
        }

        // Create the order
        $order = Order::create([
            'cafe_id' => $cafe->id,
            'cafe_table_id' => $table->id,
            'status' => 'pending',
            'total_price' => $totalPrice,
        ]);

        foreach ($orderItemsData as $itemData) {
            $order->items()->create($itemData);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dikirim! Silakan tunggu pesanan Anda.',
            'order_id' => $order->id
        ]);
    }
}
