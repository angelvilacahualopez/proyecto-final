<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\Document;
use App\Models\DocumentAccess;
use App\Models\DocumentView;

class VerDocumento extends Component
{
    public Document $document;
    public bool $allowed = false;

    public function mount(Document $document)
    {
        $this->document = $document;

        $access = DocumentAccess::query()
            ->where('user_id', auth()->id())
            ->where('document_id', $document->id)
            ->where('status', 'active')
            ->first();

        $this->allowed = (bool) $access;

        if ($this->allowed) {
            DocumentView::create([
                'document_id' => $document->id,
                'user_id' => auth()->id(),
                'ip' => request()->ip(),
                'user_agent' => substr((string) request()->userAgent(), 0, 1000),
            ]);
        }
    }

    public function render()
    {
        return view('livewire.user.ver-documento');
    }
}
