<?php

namespace App\Livewire\Support;

use App\Models\Support;
use Livewire\Component;
use Livewire\WithPagination;

class ListSupport extends Component
{
    use WithPagination;

    public function render()
    {
        $supports = Support::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('livewire.support.list', [
            'supports' => $supports,
        ]);
    }
}
