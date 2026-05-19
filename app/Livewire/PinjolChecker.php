<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\PinjolDirectory;

class PinjolChecker extends Component
{
    public $search = '';

    public function render()
    {
        $results = [];
        if (strlen($this->search) > 2) {
            $results = PinjolDirectory::where('name', 'like', '%' . $this->search . '%')
                ->take(10)
                ->get();
        }

        return view('livewire.pinjol-checker', [
            'results' => $results
        ]);
    }
}
