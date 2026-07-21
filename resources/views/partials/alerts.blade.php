@if (session('success'))
    <div class="sh-alert sh-alert-success">
        <strong>Success!</strong> {{ session('success') }}
    </div>
@endif

@if (session('warning'))
    <div class="sh-alert sh-alert-warning">
        <strong>Hold on.</strong> {{ session('warning') }}
    </div>
@endif

@if (session('error'))
    <div class="sh-alert sh-alert-error">
        <strong>Something went wrong.</strong> {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="sh-alert sh-alert-error">
        <strong>Please fix the following before continuing:</strong>
        <ul class="sh-error-list">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
