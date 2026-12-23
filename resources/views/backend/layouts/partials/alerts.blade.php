@if (is_string(session('status')))
    <div class="alert alert-success" role="status">{{ match (session('status')) {
        'profile-updated', 'password-updated' => __('common.saved'),
        default => session('status'),
    } }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
