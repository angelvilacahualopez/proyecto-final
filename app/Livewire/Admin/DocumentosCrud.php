<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Document;
use Illuminate\Support\Facades\Storage;

class DocumentosCrud extends Component
{
    use WithPagination;
    use WithFileUploads;
    public string $q = '';
    public bool $modal = false;
    public ?int $editId = null;

    public string $nombre = '';
    public string $version = '';
    public string $categoria = '';
    public string $precio = '0';
    public string $descripcion = '';
    public bool $activo = true;

    public $pdf = null;

    protected $queryString = [
        'q' => ['except' => ''],
    ];

    public function updatingQ()
    {
        $this->resetPage();
    }
    public function openCreate()
    {
        $this->resetForm();
        $this->modal = true;
    }
    public function openEdit(int $id)
    {
        $doc = Document::findOrFail($id);

        $this->editId = $doc->id;
        $this->nombre = $doc->nombre;
        $this->version = (string)($doc->version ?? '');
        $this->categoria = $doc->categoria;
        $this->precio = (string)$doc->precio;
        $this->descripcion = (string)($doc->descripcion ?? '');
        $this->activo = (bool)$doc->activo;

        $this->pdf = null;
        $this->modal = true;
    }
    public function closeModal()
    {
        $this->modal = false;
    }
    private function resetForm()
    {
        $this->reset([
            'editId','nombre','version','categoria','precio','descripcion','activo','pdf'
        ]);

        $this->activo = true;
        $this->precio = '0';
    }
    public function save()
    {
        $rules = [
            'nombre' => ['required','string','max:255'],
            'version' => ['nullable','string','max:50'],
            'categoria' => ['required','string','max:120'],
            'precio' => ['required','numeric','min:0'],
            'descripcion' => ['nullable','string','max:2000'],
            'activo' => ['boolean'],
        ];
        if ($this->pdf) {
            $rules['pdf'] = ['file','mimes:pdf','max:10240'];
        }
        $this->validate($rules);
        $doc = $this->editId ? Document::findOrFail($this->editId) : new Document();
        $doc->fill([
            'nombre' => $this->nombre,
            'version' => $this->version !== '' ? $this->version : null,
            'categoria' => $this->categoria,
            'precio' => $this->precio,
            'descripcion' => $this->descripcion !== '' ? $this->descripcion : null,
            'activo' => $this->activo,
        ]);
        if ($this->pdf) {
            if ($doc->pdf_path && Storage::disk('public')->exists($doc->pdf_path)) {
                Storage::disk('public')->delete($doc->pdf_path);
            }
            $path = $this->pdf->store('documentos', 'public');
            $doc->pdf_path = $path;
        }
        $doc->save();
        $this->modal = false;
        $this->resetForm();

        session()->flash('ok', 'Documento guardado correctamente.');
    }
    public function toggleActivo(int $id)
    {
        $doc = Document::findOrFail($id);
        $doc->activo = !$doc->activo;
        $doc->save();
    }
    public function deleteDoc(int $id)
    {
        $doc = Document::findOrFail($id);

        if ($doc->pdf_path && Storage::disk('public')->exists($doc->pdf_path)) {
            Storage::disk('public')->delete($doc->pdf_path);
        }

        $doc->delete();
        session()->flash('ok', 'Documento eliminado.');
    }
    public function render()
    {
        $docs = Document::query()
            ->when($this->q !== '', function ($query) {
                $q = $this->q;
                $query->where(function ($w) use ($q) {
                    $w->where('nombre', 'like', "%{$q}%")
                      ->orWhere('version', 'like', "%{$q}%")
                      ->orWhere('categoria', 'like', "%{$q}%");
                });
            })
            ->withCount('views')
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->paginate(10);

        return view('livewire.admin.documentos-crud', compact('docs'));
    }
}

