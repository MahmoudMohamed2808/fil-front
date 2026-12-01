<?php

namespace App\Livewire\Support;

use App\Models\Reply;
use App\Models\Support;
use App\Notifications\NewReplyNotification;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Image;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Livewire\Component;
use Illuminate\Support\Facades\Gate;

class DetailSupport extends Component implements HasSchemas
{
    use InteractsWithSchemas;

    public Support $support;
    public $data = [];

    public function mount(Support $support)
    {
        // Authorize: owner or admin
        abort_unless(
            $support->user_id === auth()->id() || Gate::allows('isAdmin'),
            403
        );
        $this->support = $support;
        // $this->load('support.replies');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('support_id')->default($this->support->id),
                Hidden::make('user_id')->default(auth('web')->id()),
                MarkdownEditor::make('message'),
            ])
            ->statePath('data')
            ->model(Reply::class);
    }

    public function submitReply()
    {
        $reply = Reply::create($this->form->getState());
        // Notify ticket owner and admins
        $owner = $this->support->user;
        $owner->notify(new NewReplyNotification($reply));
        // Notify admins (simple broadcast to all admin users)

        // Assuming a scope or gate to get admins
        foreach (\App\Models\User::where('is_admin', true)->get() as $admin) {
            $admin->notify(new NewReplyNotification($reply));
        }

        Notification::make()
            ->title('Reply added successfully')
            ->success()
            ->send();

        $this->form->fill();
        $this->load('support.replies');
    }

    public function render()
    {
        $replies = $this->support->replies()->latest()->get();
        return view('livewire.support.detail', [
            'support' => $this->support,
            'replies' => $replies,
        ]);
    }
}
