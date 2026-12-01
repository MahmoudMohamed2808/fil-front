<?php

namespace App\Livewire\Support;

use App\Models\Support;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Gate;

class AdminListSupport extends Component
{
    use WithPagination;

    public function mount()
    {
        abort_unless(Gate::allows('isAdmin'), 403);
    }

    public function render()
    {
        $supports = Support::latest()->paginate(15);

        return view('livewire.support.admin-list', [
            'supports' => $supports,
        ]);
    }
}
