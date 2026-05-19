<?php

namespace App\Livewire;

use Livewire\Component;

class ComplaintGenerator extends Component
{
    public $step = 1;
    
    // Form data
    public $name = '';
    public $nik = '';
    public $phone = '';
    public $pinjol_name = '';
    public $platform = '';
    public $chronology = '';
    
    public $isGenerated = false;

    protected $rules = [
        1 => [
            'name' => 'required|min:3',
            'nik' => 'required|numeric|digits:16',
            'phone' => 'required|min:10',
        ],
        2 => [
            'pinjol_name' => 'required|min:3',
            'platform' => 'required',
        ],
        3 => [
            'chronology' => 'required|min:20',
        ]
    ];

    public function nextStep()
    {
        $this->validate($this->rules[$this->step]);
        $this->step++;
    }

    public function previousStep()
    {
        $this->step--;
    }

    public function generate()
    {
        $this->validate($this->rules[$this->step]);
        // Do NOT store in database as per PRD requirement
        $this->isGenerated = true;
    }

    public function resetForm()
    {
        $this->reset(['step', 'name', 'nik', 'phone', 'pinjol_name', 'platform', 'chronology', 'isGenerated']);
    }

    public function render()
    {
        return view('livewire.complaint-generator');
    }
}
