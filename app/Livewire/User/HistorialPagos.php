<?php

namespace App\Livewire\User;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Payment;

class HistorialPagos extends Component
{
    use WithPagination;

    public function render()
    {
        $pagos = Payment::query()
            ->with('document')
            ->where('user_id', auth()->id())
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.user.historial-pagos', compact('pagos'));
    }
}
