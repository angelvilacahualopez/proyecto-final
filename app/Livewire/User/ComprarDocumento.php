<?php

namespace App\Livewire\User;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use App\Models\Document;
use App\Models\Payment;

class ComprarDocumento extends Component
{
    use WithFileUploads;

    public Document $document;

    public $comprobante; 
    public string $note = '';

    public function mount(Document $document)
    {
        $this->document = $document;
    }

    public function enviarPago()
    {
        $this->validate([
            'comprobante' => 'required|image|max:4096', 
            'note' => 'nullable|string|max:255',
        ], [
            'comprobante.required' => 'Debe subir un comprobante.',
            'comprobante.image' => 'El comprobante debe ser una imagen.',
            'comprobante.max' => 'El comprobante no debe pasar 4MB.',
        ]);
        $path = $this->comprobante->store('comprobantes', 'public');

        Payment::create([
            'user_id' => auth()->id(),
            'document_id' => $this->document->id,
            'amount' => $this->document->precio,
            'status' => 'pending',
            'receipt_path' => $path,
            'note' => $this->note !== '' ? $this->note : null,
        ]);

        session()->flash('ok', 'Pago enviado');
        return redirect()->route('catalogo');
    }

    public function render()
    {
        return view('livewire.user.comprar-documento');
    }
}
