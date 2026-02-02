<?php

namespace App\Livewire\User;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Cache;
use App\Models\Document;

class CatalogoDocumentos extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'tailwind';

    public string $q = '';
    public string $categoria = 'todas';

    protected $queryString = [
        'q' => ['except' => ''],
        'categoria' => ['except' => 'todas'],
        'page' => ['except' => 1],
    ];

    public function updatingQ() { $this->resetPage(); }
    public function updatingCategoria() { $this->resetPage(); }

    public function render()
    {
        // filtro
        $page = max(1, (int) request()->query('page', 1));
        $cacheKey = 'catalogo:v2:' . md5($this->q . '|' . $this->categoria . '|' . $page);

        $docs = Cache::remember($cacheKey, 60, function () {
            return Document::query()
                ->where('activo', true)
                ->when($this->categoria !== 'todas', function ($query) {
                    $query->where('categoria', $this->categoria);
                })
                ->when(trim($this->q) !== '', function ($query) {
                    $q = $this->q;
                    $query->where(function ($w) use ($q) {
                        $w->where('nombre', 'like', "%{$q}%")
                          ->orWhere('version', 'like', "%{$q}%")
                          ->orWhere('categoria', 'like', "%{$q}%");
                    });
                })
                ->orderBy('categoria')
                ->orderBy('nombre')
                ->paginate(9);
        });

        $categorias = Cache::remember('catalogo:categorias:v1', 300, function () {
            return Document::query()
                ->where('activo', true)
                ->select('categoria')
                ->distinct()
                ->orderBy('categoria')
                ->pluck('categoria')
                ->all();
        });

        return view('livewire.user.catalogo-documentos', [
            'docs' => $docs,
            'categorias' => $categorias,
        ]);
    }
}
