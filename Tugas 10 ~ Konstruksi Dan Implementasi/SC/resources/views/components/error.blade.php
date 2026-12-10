@if ($errors->any())
    <div class="bg-red-50 p-3 rounded-lg border border-text-muted">
        @foreach ($errors->all() as $error)
            <p class="mb-1! text-text">{{ $error }}</p>
        @endforeach
    </div>
@endif
