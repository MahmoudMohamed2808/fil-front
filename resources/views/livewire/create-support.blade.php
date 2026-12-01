<div class="max-w-2xl mx-auto">
    <form wire:submit="create">
        {{ $this->form }}

        <x-filament::button type="submit" class="mt-2">
            Submit
        </x-filament::button>
    </form>

    <x-filament-actions::modals />
</div>
