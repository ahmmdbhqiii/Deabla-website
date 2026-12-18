@extends('layouts.app')

@section('title', 'Dashboard Admin | DEABLA')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8"
     x-data="{ activeTabNav: 'products', openAddModal: false }">

    <!-- HEADER ADMIN -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-[var(--border-subtle)] pb-6">
        <div class="space-y-2">
            <span class="care-tag">ADMIN DASHBOARD / DEABLA</span>
            <h1 class="font-display text-2xl sm:text-4xl font-medium tracking-[-0.02em] text-[var(--text-primary)]">
                Manajemen Toko DEABLA
            </h1>
            <p class="text-sm text-[var(--text-secondary)]">
                Pantau stok produk, ubah status pesanan masuk, dan tinjau ringkasan cash flow.
            </p>
        </div>

        <div class="flex items-center gap-3 flex-wrap">
            <a href="{{ url('/') }}"
               class="btn-secondary inline-flex items-center px-4 text-sm font-medium">
                Lihat toko
            </a>

            <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit"
                        class="min-h-[44px] px-4 rounded-[10px] border border-[var(--negative)] bg-[var(--bg-surface)] hover:bg-[var(--bg-raised)] text-sm font-medium transition-colors duration-150"
                        style="color: var(--negative);">
                    Logout
                </button>
            </form>
        </div>
    </div>

    <!-- METRIK RINGKAS -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-[16px] border border-[var(--border-subtle)] bg-[var(--bg-surface)] p-5 space-y-1.5">
            <span class="text-xs text-[var(--text-muted)] block">Total produk aktif</span>
            <p class="font-mono-data text-2xl sm:text-3xl font-medium text-[var(--text-primary)]">
                {{ $products->count() }}
            </p>
        </div>

        <div class="rounded-[16px] border border-[var(--border-subtle)] bg-[var(--bg-surface)] p-5 space-y-1.5">
            <span class="text-xs text-[var(--text-muted)] block">Total pesanan tercatat</span>
            <p class="font-mono-data text-2xl sm:text-3xl font-medium text-[var(--accent-ink)]">
                {{ $orders->count() }}
            </p>
        </div>

        <div class="rounded-[16px] border border-[var(--border-subtle)] bg-[var(--bg-surface)] p-5 space-y-1.5">
            <span class="text-xs text-[var(--text-muted)] block">Total pemasukan terkonfirmasi</span>
            <p class="font-mono-data text-2xl sm:text-3xl font-medium" style="color: var(--positive);">
                Rp {{ number_format($totalPemasukan ?? 0, 0, ',', '.') }}
            </p>
        </div>
    </div>

    <!-- RINGKASAN CASH FLOW & GRAFIK -->
    <div class="rounded-[16px] border border-[var(--border-subtle)] bg-[var(--bg-surface)] p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7 space-y-4">
            <span class="care-tag">CASH FLOW / RINGKASAN</span>
            <h2 class="font-display text-xl sm:text-2xl font-medium text-[var(--text-primary)]">
                Ringkasan cash flow toko
            </h2>
            <p class="text-sm leading-6 text-[var(--text-secondary)] max-w-[54ch]">
                Perbandingan total nominal pesanan berstatus Diproses, Dikirim, dan Selesai terhadap pesanan yang masih berstatus Pending.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div class="rounded-[12px] border border-[var(--border-subtle)] bg-[var(--bg-raised)] p-4 space-y-1">
                    <span class="text-xs text-[var(--text-muted)] block">Pemasukan (Diproses/Dikirim/Selesai)</span>
                    <span class="font-mono-data text-lg font-medium block" style="color: var(--positive);">
                        Rp {{ number_format($totalPemasukan ?? 0, 0, ',', '.') }}
                    </span>
                </div>
                <div class="rounded-[12px] border border-[var(--border-subtle)] bg-[var(--bg-raised)] p-4 space-y-1">
                    <span class="text-xs text-[var(--text-muted)] block">Potensi Pending</span>
                    <span class="font-mono-data text-lg font-medium text-[#D97706] block">
                        Rp {{ number_format($totalPending ?? 0, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 flex items-center justify-center rounded-[12px] border border-[var(--border-subtle)] bg-[var(--bg-raised)] p-5">
            @if(($totalPemasukan ?? 0) === 0 && ($totalPending ?? 0) === 0)
                <p class="text-sm text-[var(--text-muted)] py-12 text-center">
                    Belum ada nominal transaksi untuk ditampilkan.
                </p>
            @else
                <div class="w-full max-w-[240px] aspect-square">
                    <canvas id="cashFlowChart" aria-label="Diagram perbandingan pemasukan dan pending"></canvas>
                </div>
            @endif
        </div>
    </div>

    <!-- NOTIFIKASI SESSION & ERROR -->
    @if(session('success'))
        <div role="status"
             class="rounded-[10px] border border-[var(--positive)] bg-[var(--bg-surface)] px-4 py-3 text-sm font-medium"
             style="color: var(--positive);">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div role="alert"
             class="rounded-[10px] border border-[var(--negative)] bg-[var(--bg-surface)] px-4 py-3 text-sm space-y-1"
             style="color: var(--negative);">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- TAB NAVIGASI -->
    <div class="flex flex-wrap items-center gap-2 border-b border-[var(--border-subtle)] pb-4" role="tablist" aria-label="Bagian dashboard">
        <button type="button"
                role="tab"
                :aria-selected="(activeTabNav === 'products').toString()"
                @click="activeTabNav = 'products'"
                :class="activeTabNav === 'products' ? 'bg-[#C22A72] text-white border-transparent' : 'bg-[var(--bg-surface)] text-[var(--text-secondary)] border-[var(--border-subtle)] hover:text-[var(--text-primary)]'"
                class="min-h-[44px] px-4 rounded-[10px] border text-sm font-medium inline-flex items-center gap-2 transition-colors duration-150">
            <span>Katalog &amp; Stok</span>
            <span class="font-mono-data text-xs opacity-80">({{ $products->count() }})</span>
        </button>

        <button type="button"
                role="tab"
                :aria-selected="(activeTabNav === 'orders').toString()"
                @click="activeTabNav = 'orders'"
                :class="activeTabNav === 'orders' ? 'bg-[#C22A72] text-white border-transparent' : 'bg-[var(--bg-surface)] text-[var(--text-secondary)] border-[var(--border-subtle)] hover:text-[var(--text-primary)]'"
                class="min-h-[44px] px-4 rounded-[10px] border text-sm font-medium inline-flex items-center gap-2 transition-colors duration-150">
            <span>Pesanan Masuk</span>
            <span class="font-mono-data text-xs opacity-80">({{ $orders->count() }})</span>
        </button>
    </div>

    <!-- TAB 1: KATALOG & STOK -->
    <section x-show="activeTabNav === 'products'" class="space-y-6" aria-label="Manajemen katalog dan stok">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="font-display text-lg font-medium text-[var(--text-primary)]">
                Daftar produk aktif
            </h2>
            <button type="button"
                    @click="openAddModal = true"
                    class="btn-primary inline-flex items-center justify-center px-5 text-sm font-medium">
                + Tambah produk baru
            </button>
        </div>

        <!-- Mobile Card List -->
        <div class="space-y-3 sm:hidden">
            @forelse($products as $product)
                <div class="rounded-[16px] border border-[var(--border-subtle)] bg-[var(--bg-surface)] p-4 space-y-4">
                    <div class="flex items-center gap-3.5">
                        <div class="w-16 h-16 rounded-[10px] border border-[var(--border-subtle)] bg-[var(--bg-raised)] overflow-hidden flex items-center justify-center shrink-0 p-1">
                            <img src="{{ asset('images/' . rawurlencode($product->image)) }}"
                                 alt="{{ $product->name }}"
                                 width="64"
                                 height="64"
                                 class="w-full h-full object-contain">
                        </div>
                        <div class="min-w-0 flex-1 space-y-0.5">
                            <span class="font-mono-data text-xs text-[var(--text-muted)] block truncate">{{ $product->category }}</span>
                            <h3 class="font-medium text-sm text-[var(--text-primary)] truncate">{{ $product->name }}</h3>
                            <p class="font-mono-data text-sm text-[var(--accent-ink)]">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-[var(--border-subtle)]">
                        <span class="font-mono-data text-sm"
                              style="color: {{ $product->stock > 0 ? 'var(--positive)' : 'var(--negative)' }};">
                            Stok: {{ $product->stock }} pcs
                        </span>

                        <div class="flex items-center gap-2">
                            <form action="{{ route('admin.updateStock', $product->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="reduce">
                                <button type="submit"
                                        aria-label="Kurangi stok {{ $product->name }}"
                                        class="min-w-[44px] min-h-[44px] rounded-[10px] border border-[var(--border-strong)] bg-[var(--bg-raised)] text-sm font-mono-data text-[var(--text-primary)] inline-flex items-center justify-center">
                                    -
                                </button>
                            </form>
                            <form action="{{ route('admin.updateStock', $product->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="add">
                                <button type="submit"
                                        aria-label="Tambah stok {{ $product->name }}"
                                        class="min-w-[44px] min-h-[44px] rounded-[10px] border border-[var(--border-strong)] bg-[var(--bg-raised)] text-sm font-mono-data text-[var(--text-primary)] inline-flex items-center justify-center">
                                    +
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-[var(--border-subtle)] flex justify-end">
                        <form action="{{ route('admin.deleteProduct', $product->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="min-h-[44px] px-3 text-xs font-medium"
                                    style="color: var(--negative);">
                                Hapus produk
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="rounded-[16px] border border-[var(--border-subtle)] bg-[var(--bg-surface)] p-8 text-center text-sm text-[var(--text-muted)]">
                    Belum ada produk tersimpan.
                </div>
            @endforelse
        </div>

        <!-- Desktop Table -->
        <div class="hidden sm:block rounded-[16px] border border-[var(--border-subtle)] bg-[var(--bg-surface)] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[var(--border-subtle)] text-xs text-[var(--text-muted)]">
                            <th class="py-3.5 px-4 font-medium">Foto</th>
                            <th class="py-3.5 px-4 font-medium">Nama produk</th>
                            <th class="py-3.5 px-4 font-medium">Kategori</th>
                            <th class="py-3.5 px-4 font-medium">Harga</th>
                            <th class="py-3.5 px-4 font-medium text-center">Stok</th>
                            <th class="py-3.5 px-4 font-medium text-center">Ubah stok</th>
                            <th class="py-3.5 px-4 font-medium text-right">Hapus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--border-subtle)]">
                        @forelse($products as $product)
                            <tr class="hover:bg-[var(--bg-raised)] transition-colors duration-150">
                                <td class="py-3.5 px-4">
                                    <div class="w-12 h-12 rounded-[8px] border border-[var(--border-subtle)] bg-[var(--bg-raised)] overflow-hidden flex items-center justify-center p-1">
                                        <img src="{{ asset('images/' . rawurlencode($product->image)) }}"
                                             alt="{{ $product->name }}"
                                             width="48"
                                             height="48"
                                             class="w-full h-full object-contain">
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 font-medium text-[var(--text-primary)]">{{ $product->name }}</td>
                                <td class="py-3.5 px-4 text-[var(--text-secondary)]">{{ $product->category }}</td>
                                <td class="py-3.5 px-4 font-mono-data text-[var(--accent-ink)]">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-center font-mono-data"
                                    style="color: {{ $product->stock > 0 ? 'var(--positive)' : 'var(--negative)' }};">
                                    {{ $product->stock }} pcs
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <form action="{{ route('admin.updateStock', $product->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="action" value="reduce">
                                            <button type="submit"
                                                    aria-label="Kurangi stok {{ $product->name }}"
                                                    class="min-w-[40px] min-h-[40px] rounded-[8px] border border-[var(--border-strong)] bg-[var(--bg-raised)] hover:bg-[var(--bg-page)] font-mono-data text-sm text-[var(--text-primary)] inline-flex items-center justify-center">
                                                -
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.updateStock', $product->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="action" value="add">
                                            <button type="submit"
                                                    aria-label="Tambah stok {{ $product->name }}"
                                                    class="min-w-[40px] min-h-[40px] rounded-[8px] border border-[var(--border-strong)] bg-[var(--bg-raised)] hover:bg-[var(--bg-page)] font-mono-data text-sm text-[var(--text-primary)] inline-flex items-center justify-center">
                                                +
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <form action="{{ route('admin.deleteProduct', $product->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="min-h-[40px] px-3 rounded-[8px] border border-[var(--border-subtle)] bg-[var(--bg-raised)] text-xs font-medium"
                                                style="color: var(--negative);">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-sm text-[var(--text-muted)]">
                                    Belum ada produk tersimpan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- TAB 2: PESANAN MASUK -->
    <section x-show="activeTabNav === 'orders'"
             x-cloak
             x-data="{ searchNota: '' }"
             class="space-y-6"
             aria-label="Daftar pesanan masuk">

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="font-display text-lg font-medium text-[var(--text-primary)]">
                Daftar pesanan masuk
            </h2>

            <div class="w-full sm:w-80">
                <label for="search-orders" class="sr-only">Cari nomor nota atau nama pemesan</label>
                <input id="search-orders"
                       type="text"
                       x-model="searchNota"
                       placeholder="Cari nomor nota atau nama..."
                       class="w-full min-h-[44px] rounded-[10px] border border-[var(--border-strong)] bg-[var(--bg-surface)] px-4 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:border-[var(--accent-ink)] focus:outline-none">
            </div>
        </div>

        <!-- Mobile Order Cards -->
        <div class="space-y-3 sm:hidden">
            @forelse($orders as $order)
                <div class="rounded-[16px] border border-[var(--border-subtle)] bg-[var(--bg-surface)] p-4 space-y-3"
                     data-search="{{ strtolower($order->order_id . ' ' . $order->name) }}"
                     x-show="searchNota.trim() === '' || $el.dataset.search.includes(searchNota.trim().toLowerCase())">

                    <div class="flex items-center justify-between gap-2 border-b border-[var(--border-subtle)] pb-2.5">
                        <span class="font-mono-data text-xs font-medium text-[var(--accent-ink)]">{{ $order->order_id }}</span>
                        <span class="care-tag">{{ $order->status }}</span>
                    </div>

                    <div class="space-y-1 text-sm">
                        <p class="font-medium text-[var(--text-primary)]">
                            {{ $order->name }}
                            <span class="font-mono-data text-xs text-[var(--text-muted)]">({{ $order->phone }})</span>
                        </p>
                        <p class="text-[var(--text-secondary)]">
                            {{ $order->product }}
                            <span class="font-mono-data text-xs text-[var(--text-primary)]">[{{ $order->size }}]</span>
                            <span class="font-mono-data text-xs text-[var(--accent-ink)]">Rp {{ number_format($order->price, 0, ',', '.') }}</span>
                        </p>
                        <p class="text-xs text-[var(--text-secondary)] leading-5">{{ $order->address }}</p>
                        <p class="font-mono-data text-xs text-[var(--text-muted)]">
                            Metode: {{ strtoupper($order->payment_method) }} / {{ $order->created_at?->timezone('Asia/Jakarta')->format('d M Y H:i') }}
                        </p>
                    </div>

                    <div class="pt-3 border-t border-[var(--border-subtle)] space-y-2">
                        <form action="{{ route('admin.updateOrderStatus', $order->order_id) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            <label for="mobile-status-{{ $order->id }}" class="sr-only">Status pesanan {{ $order->order_id }}</label>
                            <select id="mobile-status-{{ $order->id }}"
                                    name="status"
                                    class="flex-1 min-h-[44px] rounded-[10px] border border-[var(--border-strong)] bg-[var(--bg-raised)] px-3 text-sm text-[var(--text-primary)]">
                                <option value="Pending" @selected($order->status === 'Pending')>Pending</option>
                                <option value="Diproses" @selected($order->status === 'Diproses')>Diproses</option>
                                <option value="Dikirim" @selected($order->status === 'Dikirim')>Dikirim</option>
                                <option value="Selesai" @selected($order->status === 'Selesai')>Selesai</option>
                            </select>
                            <button type="submit"
                                    class="btn-secondary px-4 text-xs font-medium shrink-0">
                                Simpan
                            </button>
                        </form>

                        <form action="{{ route('admin.deleteOrder', $order->order_id) }}" method="POST" onsubmit="return confirm('Hapus pesanan ini?')" class="flex justify-end">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="min-h-[44px] px-3 text-xs font-medium"
                                    style="color: var(--negative);">
                                Hapus pesanan
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="rounded-[16px] border border-[var(--border-subtle)] bg-[var(--bg-surface)] p-8 text-center text-sm text-[var(--text-muted)]">
                    Belum ada pesanan masuk.
                </div>
            @endforelse
        </div>

        <!-- Desktop Order Table -->
        <div class="hidden sm:block rounded-[16px] border border-[var(--border-subtle)] bg-[var(--bg-surface)] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[var(--border-subtle)] text-xs text-[var(--text-muted)]">
                            <th class="py-3.5 px-4 font-medium">Nota &amp; Waktu</th>
                            <th class="py-3.5 px-4 font-medium">Pemesan</th>
                            <th class="py-3.5 px-4 font-medium">Produk &amp; Nominal</th>
                            <th class="py-3.5 px-4 font-medium">Alamat &amp; Bayar</th>
                            <th class="py-3.5 px-4 font-medium">Status</th>
                            <th class="py-3.5 px-4 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--border-subtle)]">
                        @forelse($orders as $order)
                            <tr class="hover:bg-[var(--bg-raised)] transition-colors duration-150"
                                data-search="{{ strtolower($order->order_id . ' ' . $order->name) }}"
                                x-show="searchNota.trim() === '' || $el.dataset.search.includes(searchNota.trim().toLowerCase())">

                                <td class="py-3.5 px-4 font-mono-data align-top">
                                    <span class="font-medium text-[var(--accent-ink)] block">{{ $order->order_id }}</span>
                                    <span class="text-xs text-[var(--text-muted)]">
                                        {{ $order->created_at?->timezone('Asia/Jakarta')->format('d M Y H:i') }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 align-top">
                                    <span class="font-medium text-[var(--text-primary)] block">{{ $order->name }}</span>
                                    <span class="font-mono-data text-xs text-[var(--text-secondary)]">{{ $order->phone }}</span>
                                </td>

                                <td class="py-3.5 px-4 align-top">
                                    <span class="text-[var(--text-primary)] block">{{ $order->product }}</span>
                                    <span class="font-mono-data text-xs text-[var(--text-secondary)]">
                                        Size {{ $order->size }} / Rp {{ number_format($order->price, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 align-top max-w-xs">
                                    <p class="text-xs text-[var(--text-secondary)] leading-5 break-words">{{ $order->address }}</p>
                                    <span class="font-mono-data text-xs text-[var(--text-muted)] uppercase">{{ $order->payment_method }}</span>
                                </td>

                                <td class="py-3.5 px-4 align-top">
                                    <form action="{{ route('admin.updateOrderStatus', $order->order_id) }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        <label for="status-{{ $order->id }}" class="sr-only">Status pesanan {{ $order->order_id }}</label>
                                        <select id="status-{{ $order->id }}"
                                                name="status"
                                                class="min-h-[40px] rounded-[8px] border border-[var(--border-strong)] bg-[var(--bg-raised)] px-2.5 text-xs text-[var(--text-primary)]">
                                            <option value="Pending" @selected($order->status === 'Pending')>Pending</option>
                                            <option value="Diproses" @selected($order->status === 'Diproses')>Diproses</option>
                                            <option value="Dikirim" @selected($order->status === 'Dikirim')>Dikirim</option>
                                            <option value="Selesai" @selected($order->status === 'Selesai')>Selesai</option>
                                        </select>
                                        <button type="submit"
                                                class="min-h-[40px] px-3 rounded-[8px] border border-[var(--border-strong)] bg-[var(--bg-raised)] hover:bg-[var(--bg-page)] text-xs font-medium text-[var(--text-primary)]">
                                            Simpan
                                        </button>
                                    </form>
                                </td>

                                <td class="py-3.5 px-4 text-right align-top">
                                    <form action="{{ route('admin.deleteOrder', $order->order_id) }}" method="POST" onsubmit="return confirm('Hapus riwayat pesanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="min-h-[40px] px-3 rounded-[8px] border border-[var(--border-subtle)] bg-[var(--bg-raised)] text-xs font-medium"
                                                style="color: var(--negative);">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-sm text-[var(--text-muted)]">
                                    Belum ada pesanan masuk dari customer.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- MODAL TAMBAH PRODUK BARU -->
    <div x-show="openAddModal"
         x-cloak
         role="dialog"
         aria-modal="true"
         aria-labelledby="modal-add-product-title"
         @keydown.escape.window="openAddModal = false"
         @click.self="openAddModal = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 overflow-y-auto">

        <div class="w-full max-w-md rounded-[16px] border border-[var(--border-strong)] bg-[var(--bg-surface)] p-6 sm:p-7 space-y-5 my-auto">
            <div class="flex items-center justify-between gap-4 border-b border-[var(--border-subtle)] pb-4">
                <h2 id="modal-add-product-title" class="font-display text-lg font-medium text-[var(--text-primary)]">
                    Tambah produk baru
                </h2>
                <button type="button"
                        @click="openAddModal = false"
                        aria-label="Tutup modal tambah produk"
                        class="min-w-[44px] min-h-[44px] rounded-[10px] border border-[var(--border-subtle)] bg-[var(--bg-raised)] text-[var(--text-primary)] inline-flex items-center justify-center">
                    <svg aria-hidden="true" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                        <path d="M18 6L6 18M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form action="{{ route('admin.storeProduct') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label for="product-name" class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Nama produk</label>
                    <input id="product-name"
                           type="text"
                           name="name"
                           required
                           placeholder="Contoh: DEABLA Boxy Knitwear"
                           class="w-full min-h-[44px] rounded-[10px] border border-[var(--border-strong)] bg-[var(--bg-raised)] px-4 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:border-[var(--accent-ink)] focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="product-price" class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Harga (Rp)</label>
                        <input id="product-price"
                               type="number"
                               name="price"
                               min="0"
                               required
                               placeholder="350000"
                               class="w-full min-h-[44px] rounded-[10px] border border-[var(--border-strong)] bg-[var(--bg-raised)] px-4 py-2.5 font-mono-data text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:border-[var(--accent-ink)] focus:outline-none">
                    </div>
                    <div>
                        <label for="product-stock" class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Stok awal</label>
                        <input id="product-stock"
                               type="number"
                               name="stock"
                               min="0"
                               required
                               placeholder="20"
                               class="w-full min-h-[44px] rounded-[10px] border border-[var(--border-strong)] bg-[var(--bg-raised)] px-4 py-2.5 font-mono-data text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:border-[var(--accent-ink)] focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="product-category" class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Kategori</label>
                    <input id="product-category"
                           type="text"
                           name="category"
                           required
                           placeholder="Heavyweight Hoodie"
                           class="w-full min-h-[44px] rounded-[10px] border border-[var(--border-strong)] bg-[var(--bg-raised)] px-4 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:border-[var(--accent-ink)] focus:outline-none">
                </div>

                <div>
                    <label for="product-image" class="block text-sm font-medium text-[var(--text-primary)] mb-1.5">Foto produk (JPG/PNG/WebP)</label>
                    <input id="product-image"
                           type="file"
                           name="image"
                           accept="image/*"
                           required
                           class="w-full text-xs text-[var(--text-secondary)] file:mr-3 file:min-h-[40px] file:px-4 file:rounded-[8px] file:border-0 file:bg-[#C22A72] file:text-white file:text-xs file:font-medium">
                </div>

                <button type="submit"
                        class="btn-primary w-full inline-flex items-center justify-center px-5 text-sm font-medium mt-2">
                    Simpan produk
                </button>
            </form>
        </div>
    </div>

</div>

<div id="chart-payload"
     data-labels="{{ json_encode($chartData['labels'] ?? ['Pemasukan', 'Pending']) }}"
     data-values="{{ json_encode($chartData['data'] ?? [0, 0]) }}"></div>

<script defer src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    window.addEventListener('load', function () {
        const canvas = document.getElementById('cashFlowChart');
        const payload = document.getElementById('chart-payload');
        if (!canvas || !payload || typeof Chart === 'undefined') {
            return;
        }

        const labels = JSON.parse(payload.getAttribute('data-labels'));
        const dataValues = JSON.parse(payload.getAttribute('data-values'));
        const labelColor = getComputedStyle(document.documentElement).getPropertyValue('--text-secondary').trim() || '#A8A8B2';

        new Chart(canvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: dataValues,
                    backgroundColor: ['#34B37E', '#D97706'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: labelColor,
                            font: {
                                size: 11,
                                family: 'JetBrains Mono, monospace'
                            }
                        }
                    }
                },
                cutout: '70%'
            }
        });
    });
</script>
@endsection
