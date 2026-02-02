<?php

namespace App\Livewire\User;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\DocumentAccess;

class MisDocumentos extends Component
{
    use WithPagination;

    public function render()
    {
        $items = DocumentAccess::query()
            ->with('document')
            ->where('user_id', auth()->id())
            ->where('status', 'active')
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.user.mis-documentos', compact('items'));
    }
}
