@php
    $currentRouteName = Route::currentRouteName();
@endphp

<nav class="navbar navbar-expand-md navbar-dark bg-primary">
    <div class="container">
        <a href="{{ route('home') }}" class="navbar-brand mb-0 h1"><i class="bi-hexagon-fill me-2"></i> Data Master</a>

        @auth
            <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="d-flex align-items-center ms-md-auto">
                <a href="{{ route('profile') }}" class="btn btn-outline-light my-2">
                    <i class="bi-person-circle me-1"></i> {{ Auth::user()->name }}
                </a>

            <form action="{{ route('logout') }}" method="POST" class="ms-md-2">
                 @csrf
                <button type="submit" class="btn btn-light my-2">
                    <i class="bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
        @endauth
    </div>
</nav>
