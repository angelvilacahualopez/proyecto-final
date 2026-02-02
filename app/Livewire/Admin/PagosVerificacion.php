<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use App\Models\Payment;
use App\Models\DocumentAccess;

class PagosVerificacion extends Component
{
    use WithPagination;

    public string $q = '';
    public ?int $selectedId = null;
    public string $note = '';

    protected $queryString = [
        'q' => ['except' => ''],
    ];

    public function updatingQ()
    {
        $this->resetPage();
    }

    public function seleccionar(int $id)
    {
        $this->selectedId = $id;
        $this->note = '';
    }

    public function aprobar(int $id)
    {
        DB::transaction(function () use ($id) {
            $p = Payment::lockForUpdate()->findOrFail($id);

            $p->status = 'approved';
            $p->reviewed_by = auth()->id();
            $p->reviewed_at = now();
            $p->note = $this->note !== '' ? $this->note : null;
            $p->save();
            DocumentAccess::updateOrCreate(
                ['user_id' => $p->user_id, 'document_id' => $p->document_id],
                [
                    'payment_id' => $p->id,
                    'status' => 'active',
                    'starts_at' => now(),
                    'ends_at' => null,
                ]
            );
        });

        $this->selectedId = null;
        $this->note = '';
        session()->flash('ok', 'Pago aprobado');
    }

    public function rechazar(int $id)
    {
        $p = Payment::findOrFail($id);

        $p->status = 'rejected';
        $p->reviewed_by = auth()->id();
        $p->reviewed_at = now();
        $p->note = $this->note !== '' ? $this->note : 'Rechazado';
        $p->save();

        $this->selectedId = null;
        $this->note = '';
        session()->flash('ok', 'Pago rechazado');
    }

    public function render()
    {
        $pagos = Payment::query()
            ->with(['user','document'])
            ->when($this->q !== '', function ($query) {
                $q = $this->q;
                $query->whereHas('user', fn($u) => $u->where('name','like',"%{$q}%")->orWhere('email','like',"%{$q}%"))
                      ->orWhereHas('document', fn($d) => $d->where('nombre','like',"%{$q}%")->orWhere('categoria','like',"%{$q}%"));
            })
            ->orderByRaw("FIELD(status,'pending','rejected','approved')")
            ->orderByDesc('id')
            ->paginate(10);

        $selected = $this->selectedId ? Payment::with(['user','document'])->find($this->selectedId) : null;

        return view('livewire.admin.pagos-verificacion', compact('pagos','selected'));
    }
}
