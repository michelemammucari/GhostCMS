@foreach (['Success' => 'success', 'message' => 'success', 'Fail' => 'danger'] as $key => $type)
    @if (session($key))
        <div class="alert alert-{{ $type }}" role="{{ $type === 'danger' ? 'alert' : 'status' }}">{{ session($key) }}</div>
    @endif
@endforeach
