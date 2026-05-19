<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LegalDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LegalDocumentController extends Controller
{
    public function index()
    {
        $documents = LegalDocument::latest()->paginate(10);
        return view('admin.legal.index', compact('documents'));
    }

    public function create()
    {
        return view('admin.legal.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'file' => 'required|file|mimes:pdf|max:10240', // 10MB Max
        ]);
        
        $path = $request->file('file')->store('public/legal');
        
        LegalDocument::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'file_path' => Storage::url($path),
        ]);

        return redirect()->route('admin.legal.index')->with('success', 'Dokumen hukum berhasil diunggah.');
    }

    public function edit(LegalDocument $legal)
    {
        return view('admin.legal.edit', compact('legal'));
    }

    public function update(Request $request, LegalDocument $legal)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'file' => 'nullable|file|mimes:pdf|max:10240',
        ]);
        
        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'],
        ];

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('public/legal');
            $data['file_path'] = Storage::url($path);
        }

        $legal->update($data);
        return redirect()->route('admin.legal.index')->with('success', 'Dokumen hukum berhasil diupdate.');
    }

    public function destroy(LegalDocument $legal)
    {
        $legal->delete();
        return redirect()->route('admin.legal.index')->with('success', 'Dokumen hukum berhasil dihapus.');
    }
}
