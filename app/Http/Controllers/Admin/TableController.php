<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Table::query();

        // Filter by location
        if ($request->has('location') && $request->location != '') {
            $query->where('location', $request->location);
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $tables = $query->orderBy('table_number')->get();
        $locations = Table::distinct()->pluck('location');

        return view('admin.tables.index', compact('tables', 'locations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tables.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'table_number' => 'required|string|max:50|unique:tables,table_number',
            'capacity' => 'required|integer|min:1|max:50',
            'location' => 'nullable|string|max:100',
            'status' => 'required|in:available,occupied,reserved,cleaning',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        Table::create([
            'table_number' => $request->table_number,
            'capacity' => $request->capacity,
            'location' => $request->location,
            'status' => $request->status,
            'notes' => $request->notes,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('admin.tables.index')
            ->with('success', 'Meja berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Table $table)
    {
        return view('admin.tables.show', compact('table'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Table $table)
    {
        return view('admin.tables.edit', compact('table'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Table $table)
    {
        $request->validate([
            'table_number' => 'required|string|max:50|unique:tables,table_number,' . $table->id,
            'capacity' => 'required|integer|min:1|max:50',
            'location' => 'nullable|string|max:100',
            'status' => 'required|in:available,occupied,reserved,cleaning',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $table->update([
            'table_number' => $request->table_number,
            'capacity' => $request->capacity,
            'location' => $request->location,
            'status' => $request->status,
            'notes' => $request->notes,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('admin.tables.index')
            ->with('success', 'Meja berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Table $table)
    {
        // Cek apakah meja sedang digunakan
        if ($table->status === 'occupied') {
            return redirect()->route('admin.tables.index')
                ->with('error', 'Meja tidak dapat dihapus karena sedang digunakan!');
        }

        $table->delete();

        return redirect()->route('admin.tables.index')
            ->with('success', 'Meja berhasil dihapus!');
    }

    // Method untuk update status meja
    public function updateStatus(Request $request, Table $table)
    {
        $request->validate([
            'status' => 'required|in:available,occupied,reserved,cleaning',
        ]);

        $table->update(['status' => $request->status]);

        return redirect()->back()
            ->with('success', 'Status meja berhasil diperbarui!');
    }
}
