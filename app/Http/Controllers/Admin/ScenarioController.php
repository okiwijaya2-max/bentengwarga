<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scenario;
use App\Models\LegalDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ScenarioController extends Controller
{
    public function index()
    {
        $scenarios = Scenario::with('legalDocument')->latest()->paginate(10);
        return view('admin.scenarios.index', compact('scenarios'));
    }

    public function create()
    {
        $legalDocuments = LegalDocument::all();
        return view('admin.scenarios.create', compact('legalDocuments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'symptom_keywords' => 'required|max:255',
            'description' => 'required',
            'quick_action_script' => 'nullable',
            'legal_document_id' => 'nullable|exists:legal_documents,id',
        ]);
        
        $validated['slug'] = Str::slug($validated['title']);

        Scenario::create($validated);
        return redirect()->route('admin.scenarios.index')->with('success', 'Skenario berhasil ditambahkan.');
    }

    public function edit(Scenario $scenario)
    {
        $legalDocuments = LegalDocument::all();
        return view('admin.scenarios.edit', compact('scenario', 'legalDocuments'));
    }

    public function update(Request $request, Scenario $scenario)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'symptom_keywords' => 'required|max:255',
            'description' => 'required',
            'quick_action_script' => 'nullable',
            'legal_document_id' => 'nullable|exists:legal_documents,id',
        ]);
        
        if ($scenario->title !== $validated['title']) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        $scenario->update($validated);
        return redirect()->route('admin.scenarios.index')->with('success', 'Skenario berhasil diupdate.');
    }

    public function destroy(Scenario $scenario)
    {
        $scenario->delete();
        return redirect()->route('admin.scenarios.index')->with('success', 'Skenario berhasil dihapus.');
    }
}
