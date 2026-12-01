<div class="max-w-3xl mx-auto space-y-6">
    <h1 class="text-2xl font-bold">{{ $support->title }}</h1>
    <p class="text-gray-700">{{ $support->message }}</p>
    <h2 class="mt-8 text-xl font-semibold">Replies</h2>
    <div class="space-y-4">
        @foreach($replies as $reply)
            <div class="p-3 border rounded">
                <p class="font-medium">{{ $reply->user->name }} <span class="text-sm text-gray-500">{{ $reply->created_at->diffForHumans() }}</span></p>
                <p class="mt-1">{{ $reply->message }}</p>
            </div>
        @endforeach
    </div>

    <h2 class="mt-8 text-xl font-semibold">Add a Reply</h2>
    <form wire:submit.prevent="submitReply">
        <{{ $this->form }} />
        <button type="submit" class="mt-2 btn-primary">Submit Reply</button>
    </form>
</div>
