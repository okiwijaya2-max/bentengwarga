<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Scenario;
use App\Models\PinjolDirectory;
use App\Models\LegalDocument;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'articles' => Article::count(),
            'scenarios' => Scenario::count(),
            'pinjol_directories' => PinjolDirectory::count(),
            'legal_documents' => LegalDocument::count(),
        ];
        
        return view('dashboard', compact('stats'));
    }
}
