@extends('layouts.app')

@section('title', 'Login Admin | DEABLA')

@section('content')
<div class="min-h-[calc(100dvh-160px)] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md rounded-[16px] border border-[var(--border-subtle)] bg-[var(--bg-surface)] p-6 sm:p-8 space-y-6 animate-enter">

        <div class="space-y-3 border-b border-[var(--border-subtle)] pb-5">
            <span class="care-tag">ADMIN PORTAL / DEABLA</span>
            <h1 class="font-display text-2xl sm:text-3xl font-medium tracking-[-0.02em] text-[var(--text-primary)]">
                Masuk ke panel admin
            </h1>
            <p class="text-sm leading-6 text-[var(--text-secondary)]">
                Kelola stok produk, pantau pesanan masuk, dan periksa ringkasan cash flow toko.
            </p>
        </div>

        @if(session('error'))
            <div role="alert"
                 class="rounded-[10px] border border-[var(--negative)] bg-[var(--bg-raised)] px-4 py-3 text-sm"
                 style="color: var(--negative);">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div role="status"
                 class="rounded-[10px] border border-[var(--positive)] bg-[var(--bg-raised)] px-4 py-3 text-sm"
                 style="color: var(--positive);">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div role="alert"
                 class="rounded-[10px] border border-[var(--negative)] bg-[var(--bg-raised)] px-4 py-3 text-sm space-y-1"
                 style="color: var(--negative);">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="admin-username" class="block text-sm font-medium text-[var(--text-primary)] mb-2">
                    Username admin
                </label>
                <input id="admin-username"
                       type="text"
                       name="username"
                       value="{{ old('username') }}"
                       required
                       autocomplete="username"
                       placeholder="Masukkan username"
                       class="w-full min-h-[44px] rounded-[10px] border border-[var(--border-strong)] bg-[var(--bg-raised)] px-4 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:border-[var(--accent-ink)] focus:outline-none transition-colors duration-150">
            </div>

            <div>
                <label for="admin-password" class="block text-sm font-medium text-[var(--text-primary)] mb-2">
                    Password
                </label>
                <input id="admin-password"
                       type="password"
                       name="password"
                       required
                       autocomplete="current-password"
                       placeholder="Masukkan password"
                       class="w-full min-h-[44px] rounded-[10px] border border-[var(--border-strong)] bg-[var(--bg-raised)] px-4 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:border-[var(--accent-ink)] focus:outline-none transition-colors duration-150">
            </div>

            <button type="submit"
                    class="btn-primary w-full inline-flex items-center justify-center px-5 text-sm font-medium mt-2">
                Masuk ke dashboard
            </button>
        </form>

        <div class="pt-4 border-t border-[var(--border-subtle)] text-center">
            <a href="{{ url('/') }}"
               class="inline-flex min-h-[44px] items-center text-sm text-[var(--text-secondary)] hover:text-[var(--text-primary)] transition-colors duration-150">
                Kembali ke toko
            </a>
        </div>

    </div>
</div>
@endsection
