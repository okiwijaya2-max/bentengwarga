<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PinjolDirectory;
use Illuminate\Http\Request;

class PinjolController extends Controller
{
    public function index()
    {
        $directories = PinjolDirectory::latest()->paginate(15);
        return view('admin.pinjol.index', compact('directories'));
    }

    public function create()
    {
        return view('admin.pinjol.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'status' => 'required|in:legal,ilegal',
            'ojk_license_number' => 'nullable|max:255',
        ]);
        
        PinjolDirectory::create($validated);
        return redirect()->route('admin.pinjol.index')->with('success', 'Data pinjol berhasil ditambahkan.');
    }

    public function edit(PinjolDirectory $pinjol)
    {
        return view('admin.pinjol.edit', compact('pinjol'));
    }

    public function update(Request $request, PinjolDirectory $pinjol)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'status' => 'required|in:legal,ilegal',
            'ojk_license_number' => 'nullable|max:255',
        ]);

        $pinjol->update($validated);
        return redirect()->route('admin.pinjol.index')->with('success', 'Data pinjol berhasil diupdate.');
    }

    public function destroy(PinjolDirectory $pinjol)
    {
        $pinjol->delete();
        return redirect()->route('admin.pinjol.index')->with('success', 'Data pinjol berhasil dihapus.');
    }
}
