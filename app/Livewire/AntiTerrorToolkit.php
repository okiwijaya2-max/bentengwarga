<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Scenario;

class AntiTerrorToolkit extends Component
{
    public $search = '';

    public function render()
    {
        $scenarios = Scenario::with('legalDocument')
            ->when($this->search, function($query) {
                $query->where('title', 'like', '%'.$this->search.'%')
                      ->orWhere('symptom_keywords', 'like', '%'.$this->search.'%');
            })
            ->get();

        return view('livewire.anti-terror-toolkit', [
            'scenarios' => $scenarios
        ]);
    }
}
