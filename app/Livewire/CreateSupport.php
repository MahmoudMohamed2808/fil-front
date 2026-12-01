<?php

namespace App\Livewire;

use App\Models\Support;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Image;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Illuminate\Contracts\View\View;
use Filament\Schemas\Schema;

use Livewire\Component;
use Symfony\Component\HttpFoundation\RedirectResponse;

class CreateSupport extends Component  implements HasSchemas
{
    use InteractsWithSchemas;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('user_id')->default(auth('web')->id()),
                TextInput::make('name')
                ->default(auth('web')->user()->name)
                    ->required(),

                TextInput::make('title')
                    ->required(),
                MarkdownEditor::make('message'),


            ])
            ->statePath('data')
            ->model(Support::class);
    }

    public function create()
    {

        $support = Support::create($this->form->getState());
        $this->form->fill();
        Notification::make()
            ->title('Support created successfully')
            ->success()
            ->send();
        return redirect()->route('dashboard');

    }

    public function render()
    {
        return view('livewire.create-support');
    }
}
