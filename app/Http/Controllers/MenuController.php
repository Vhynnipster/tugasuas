<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class MenuController extends Controller
{
    private function getCafe()
    {
        $cafe = Auth::user()->cafe;
        if (!$cafe) {
            abort(403, 'Silakan buat profil cafe terlebih dahulu.');
        }
        return $cafe;
    }

    public function index()
    {
        $cafe = $this->getCafe();
        $menus = $cafe->menus()->orderBy('category')->orderBy('name')->get();
        return view('menu.index', compact('menus'));
    }

    public function create()
    {
        return view('menu.create');
    }

    public function store(Request $request)
    {
        $cafe = $this->getCafe();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:2048'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '', $image->getClientOriginalName());
            
            $dirPath = public_path('uploads/menus');
            if (!File::isDirectory($dirPath)) {
                File::makeDirectory($dirPath, 0755, true, true);
            }

            $image->move($dirPath, $filename);
            $imagePath = 'uploads/menus/' . $filename;
        }

        $cafe->menus()->create([
            'name' => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imagePath,
            'is_available' => $request->has('is_available'),
        ]);

        return redirect()->route('menu.index')->with('success', 'Item menu berhasil ditambahkan!');
    }

    public function edit(Menu $menu)
    {
        $cafe = $this->getCafe();
        if ($menu->cafe_id !== $cafe->id) {
            abort(403, 'Akses ditolak.');
        }

        return view('menu.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $cafe = $this->getCafe();
        if ($menu->cafe_id !== $cafe->id) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:2048'],
        ]);

        $data = [
            'name' => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'description' => $request->description,
            'is_available' => $request->has('is_available'),
        ];

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($menu->image && File::exists(public_path($menu->image))) {
                File::delete(public_path($menu->image));
            }

            $image = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_.-]/', '', $image->getClientOriginalName());
            
            $dirPath = public_path('uploads/menus');
            if (!File::isDirectory($dirPath)) {
                File::makeDirectory($dirPath, 0755, true, true);
            }

            $image->move($dirPath, $filename);
            $data['image'] = 'uploads/menus/' . $filename;
        }

        $menu->update($data);

        return redirect()->route('menu.index')->with('success', 'Item menu berhasil diperbarui!');
    }

    public function destroy(Menu $menu)
    {
        $cafe = $this->getCafe();
        if ($menu->cafe_id !== $cafe->id) {
            abort(403, 'Akses ditolak.');
        }

        // Delete image if exists
        if ($menu->image && File::exists(public_path($menu->image))) {
            File::delete(public_path($menu->image));
        }

        $menu->delete();

        return redirect()->route('menu.index')->with('success', 'Item menu berhasil dihapus!');
    }

    public function toggleAvailability(Menu $menu)
    {
        $cafe = $this->getCafe();
        if ($menu->cafe_id !== $cafe->id) {
            abort(403, 'Akses ditolak.');
        }

        $menu->update([
            'is_available' => !$menu->is_available
        ]);

        return redirect()->route('menu.index')->with('success', 'Status ketersediaan menu berhasil diubah!');
    }
}
