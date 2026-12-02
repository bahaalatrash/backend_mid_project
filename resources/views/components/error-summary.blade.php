@if ($errors->any())
    <div class="alert bk-alert bk-alert-error alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-octagon-fill"></i>
        <div>
            <ul class="mb-0">
                @foreach ($errors->all() as $errorMessage)
                    <li>{{ $errorMessage }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
