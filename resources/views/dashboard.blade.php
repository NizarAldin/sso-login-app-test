@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                @if ($user->avatar)
                    <img src="{{ $user->avatar }}" class="rounded-circle mb-3" width="80" height="80"
                         alt="avatar" referrerpolicy="no-referrer">
                @endif
                <h5 class="mb-0">{{ $user->name }}</h5>
                <p class="text-muted mb-2">{{ $user->email }}</p>
                <span class="badge bg-{{ $user->isAdmin() ? 'danger' : 'secondary' }}">{{ $user->role }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>Notifikasi</strong>
                @if ($user->unreadNotifications->count())
                    <form action="{{ route('notifikasi.baca') }}" method="POST">
                        @csrf
                        <button class="btn btn-sm btn-outline-primary">Tandai semua dibaca</button>
                    </form>
                @endif
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($notifikasi as $n)
                    <li class="list-group-item d-flex justify-content-between {{ $n->read_at ? '' : 'fw-semibold' }}">
                        <span>{{ $n->data['pesan'] }}</span>
                        <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada notifikasi.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
