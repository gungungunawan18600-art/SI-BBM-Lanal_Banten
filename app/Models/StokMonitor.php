<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\StokBBM; // Pastikan nama modelmu benar

class StokMonitor extends Component
{
    public function render()
    {
        return view('livewire.stok-monitor', [
            'stok' => StokBBM::all()
        ]);
    }
}