<?php

namespace App\Livewire\Proyecto;

use App\Models\Lote;
use App\Models\Proyecto;
use Livewire\Component;

class LotesMap extends Component
{
    public Proyecto $proyecto;
    
    // Modal state
    public $showModal = false;
    public $selectedLoteId = null;

    public function mount(Proyecto $proyecto)
    {
        $this->proyecto = $proyecto;
    }

    public function selectLote($loteId)
    {
        $this->selectedLoteId = $loteId;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedLoteId = null;
    }

    public function render()
    {
        $lotesGrouped = $this->proyecto->lotes()
            ->orderBy('manzana')
            ->orderBy('numero')
            ->get()
            ->groupBy('manzana');
            
        $loteSeleccionado = $this->selectedLoteId ? Lote::find($this->selectedLoteId) : null;

        return view('livewire.proyecto.lotes-map', [
            'lotesGrouped' => $lotesGrouped,
            'loteSeleccionado' => $loteSeleccionado
        ]);
    }
}
