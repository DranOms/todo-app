{{-- 
    Reusable Bootstrap Alert Component for Flash Messages
    
    Usage in any view:
        <x-alerts />
    
    Flash from controller:
        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
        return redirect()->back()->with('error', 'Something went wrong.');
        return redirect()->back()->with('warning', 'Please note this warning.');
        return redirect()->back()->with('info', 'Information message.');
--}}

@php
    $alerts = [
        'success' => [
            'class' => 'alert-success',
            'icon' => 'bi-check-circle-fill',
            'title' => 'Success',
        ],
        'error' => [
            'class' => 'alert-danger',
            'icon' => 'bi-exclamation-triangle-fill',
            'title' => 'Error',
        ],
        'warning' => [
            'class' => 'alert-warning',
            'icon' => 'bi-exclamation-circle-fill',
            'title' => 'Warning',
        ],
        'info' => [
            'class' => 'alert-info',
            'icon' => 'bi-info-circle-fill',
            'title' => 'Information',
        ],
    ];
@endphp

<!-- Success Alert -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
        <div class="d-flex align-items-start">
            <i class="bi bi-check-circle-fill me-3 mt-1" style="font-size: 1.25rem;"></i>
            <div class="grow">
                <div class="fw-bold mb-1">
                    <i class="bi bi-check-circle"></i> Success
                </div>
                <p class="mb-0 small">
                    {{ session('success') }}
                </p>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
@endif

<!-- Error/Danger Alert -->
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
        <div class="d-flex align-items-start">
            <i class="bi bi-exclamation-triangle-fill me-3 mt-1" style="font-size: 1.25rem;"></i>
            <div class="grow">
                <div class="fw-bold mb-1">
                    <i class="bi bi-exclamation-circle"></i> Error
                </div>
                <p class="mb-0 small">
                    {{ session('error') }}
                </p>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
@endif

<!-- Warning Alert -->
@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
        <div class="d-flex align-items-start">
            <i class="bi bi-exclamation-circle-fill me-3 mt-1" style="font-size: 1.25rem;"></i>
            <div class="grow">
                <div class="fw-bold mb-1">
                    <i class="bi bi-exclamation-diamond"></i> Warning
                </div>
                <p class="mb-0 small">
                    {{ session('warning') }}
                </p>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
@endif

<!-- Info Alert -->
@if(session('info'))
    <div class="alert alert-info alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
        <div class="d-flex align-items-start">
            <i class="bi bi-info-circle-fill me-3 mt-1" style="font-size: 1.25rem;"></i>
            <div class="grow">
                <div class="fw-bold mb-1">
                    <i class="bi bi-info-circle"></i> Information
                </div>
                <p class="mb-0 small">
                    {{ session('info') }}
                </p>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
@endif

<!-- Validation Errors Alert -->
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
        <div class="d-flex align-items-start">
            <i class="bi bi-exclamation-triangle-fill me-3 mt-1" style="font-size: 1.25rem;"></i>
            <div class="grow">
                <div class="fw-bold mb-2">
                    <i class="bi bi-exclamation-circle"></i> Please Fix the Following Errors
                </div>
                <ul class="mb-0 small ps-3">
                    @foreach($errors->all() as $error)
                        <li class="mb-1">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
@endif

<style>
    .alert {
        border-radius: 0.5rem;
        animation: slideInDown 0.3s ease-out;
    }

    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-1rem);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .alert-success .btn-close {
        filter: invert(0) brightness(0.5);
    }

    .alert-danger .btn-close {
        filter: invert(0) brightness(0.5);
    }

    .alert-warning .btn-close {
        filter: invert(0) brightness(0.5);
    }

    .alert-info .btn-close {
        filter: invert(0) brightness(0.5);
    }

    .alert-dismissible {
        padding: 1rem 1.25rem;
    }

    .alert-dismissible .btn-close {
        position: absolute;
        top: 1rem;
        right: 1rem;
        padding: 0.25rem;
    }

    .bi {
        vertical-align: -0.125em;
    }
</style>
