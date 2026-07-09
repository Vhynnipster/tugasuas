<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $cafe = $user->cafe;
        
        if (!$cafe) {
            // Fallback if somehow cafe is missing
            $cafe = $user->cafe()->create([
                'name' => $user->name . "'s Cafe",
                'description' => 'Selamat datang di cafe kami!',
                'address' => 'Alamat belum diatur',
            ]);
        }

        $menusCount = $cafe->menus()->count();
        $tablesCount = $cafe->tables()->count();

        // Auto-create a default table if none exists so customer preview is always accessible
        if ($tablesCount === 0) {
            $cafe->tables()->create([
                'table_number' => 'Meja 1',
                'identifier' => Str::random(12),
            ]);
            $tablesCount = 1;
        }

        $firstTable = $cafe->tables()->first();

        $orders = $cafe->orders()
            ->with(['table', 'items.menu'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard', compact('cafe', 'menusCount', 'tablesCount', 'firstTable', 'orders'));
    }

    public function updateCafe(Request $request)
    {
        $user = Auth::user();
        $cafe = $user->cafe;

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'address' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ]);

        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'address' => $request->address,
        ];

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($cafe->logo && File::exists(public_path($cafe->logo))) {
                File::delete(public_path($cafe->logo));
            }

            $logo = $request->file('logo');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '', $logo->getClientOriginalName());
            
            // Ensure directory exists
            $dirPath = public_path('uploads/logos');
            if (!File::isDirectory($dirPath)) {
                File::makeDirectory($dirPath, 0755, true, true);
            }

            $logo->move($dirPath, $filename);
            $data['logo'] = 'uploads/logos/' . $filename;
        }

        $cafe->update($data);

        return redirect()->route('dashboard')->with('success', 'Profil Cafe berhasil diperbarui!');
    }

    public function completeOrder(Order $order)
    {
        $cafe = Auth::user()->cafe;
        if ($order->cafe_id !== $cafe->id) {
            abort(403, 'Akses ditolak.');
        }

        $order->update(['status' => 'completed']);

        return redirect()->route('dashboard')->with('success', 'Pesanan berhasil diselesaikan!');
    }

    public function checkNewOrders()
    {
        $cafe = Auth::user()->cafe;
        if (!$cafe) {
            return response()->json(['count' => 0, 'orders' => []]);
        }

        $newOrders = $cafe->orders()
            ->with('table')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'count' => $newOrders->count(),
            'orders' => $newOrders->map(function($order) {
                return [
                    'id' => $order->id,
                    'table_name' => $order->table->table_number,
                    'time' => $order->created_at->diffForHumans(),
                    'total_price' => 'Rp ' . number_format($order->total_price, 0, ',', '.')
                ];
            })
        ]);
    }
}
