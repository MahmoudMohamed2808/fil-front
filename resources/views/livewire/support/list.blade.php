<div class="space-y-4">
    @foreach($supports as $support)
        <div class="p-4 border rounded-lg">
            <h2 class="text-lg font-semibold">{{ $support->title }}</h2>
            <p class="text-gray-500">Created at: {{ $support->created_at->format('Y-m-d') }}</p>
            <a href="{{ route('support.show', $support) }}" class="text-blue-600 hover:underline">View Details</a>
        </div>
    @endforeach

    {{ $supports->links() }}
</div>
