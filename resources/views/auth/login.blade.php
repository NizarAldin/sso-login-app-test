@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4 text-center">
                <h4 class="mb-1">Masuk ke {{ config('app.name') }}</h4>
                <p class="text-muted mb-4">Gunakan akun Google Anda untuk login</p>
                @if (config('services.google.allowed_domain'))
                    <p class="small text-muted">Hanya akun email &#64;{{ config('services.google.allowed_domain') }} yang diizinkan. (fr fr)</p>
                @endif
                <a href="{{ route('google.redirect') }}"
                   class="btn btn-outline-dark w-100 d-flex align-items-center justify-content-center gap-2 py-2">
                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"
                         width="20" alt="Google">
                    Login dengan Google
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
