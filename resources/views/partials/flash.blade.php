@if (session('success'))
    <p class="success" role="status">{{ session('success') }}</p>
@endif

@if (session('error'))
    <p class="error" role="alert">{{ session('error') }}</p>
@endif