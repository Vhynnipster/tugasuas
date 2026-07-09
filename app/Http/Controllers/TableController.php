<?php

namespace App\Http\Controllers;

use App\Models\CafeTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TableController extends Controller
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
        $tables = $cafe->tables()->orderBy('table_number')->get();
        return view('tables.index', compact('tables'));
    }

    public function store(Request $request)
    {
        $cafe = $this->getCafe();

        $request->validate([
            'table_number' => ['required', 'string', 'max:50'],
        ]);

        // Generate unique identifier
        do {
            $identifier = Str::random(12);
        } while (CafeTable::where('identifier', $identifier)->exists());

        $cafe->tables()->create([
            'table_number' => $request->table_number,
            'identifier' => $identifier,
        ]);

        return redirect()->route('tables.index')->with('success', 'Meja baru berhasil ditambahkan!');
    }

    public function destroy(CafeTable $table)
    {
        $cafe = $this->getCafe();
        if ($table->cafe_id !== $cafe->id) {
            abort(403, 'Akses ditolak.');
        }

        $table->delete();

        return redirect()->route('tables.index')->with('success', 'Meja berhasil dihapus!');
    }
}
