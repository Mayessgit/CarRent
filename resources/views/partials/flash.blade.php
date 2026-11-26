<div class="flash-stack">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" data-autodismiss>
            <i class="bi bi-check-circle-fill"></i>
            <div class="flex-grow-1">{{ session('success') }}</div>
            <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert" data-autodismiss>
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div class="flex-grow-1">{{ session('error') }}</div>
            <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    @if (session('status'))
        <div class="alert alert-info alert-dismissible fade show" role="alert" data-autodismiss>
            <i class="bi bi-info-circle-fill"></i>
            <div class="flex-grow-1">{{ session('status') }}</div>
            <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    @if ($errors->any() && ! session('success') && ! session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div class="flex-grow-1">
                <strong>Veuillez corriger les erreurs suivantes :</strong>
                <ul class="mb-0 mt-1 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="btn-close ms-2" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif
</div>
