@extends('layouts.app')

@section('title', 'Jurnal & Filosofi | DEABLA')

@section('content')
<article class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 sm:pt-16 pb-12">

    <!-- 1. EDITORIAL HEADER -->
    <header class="pb-10 border-b border-[var(--border-subtle)] space-y-5 animate-enter">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3">
                <span class="care-tag">JOURNAL / ISSUE 01</span>
                <span class="font-mono-data text-xs text-[var(--text-muted)]">Est. 3 menit baca</span>
            </div>
            <a href="{{ url('/') }}"
               class="inline-flex min-h-[44px] items-center text-sm font-medium text-[var(--text-secondary)] hover:text-[var(--text-primary)] transition-colors duration-150">
                Kembali ke katalog
            </a>
        </div>

        <h1 class="font-display text-[clamp(2rem,4.5vw,3.5rem)] font-medium leading-[1.08] tracking-[-0.025em] text-[var(--text-primary)] max-w-3xl">
            Motto, standar 310 GSM, dan filosofi DEABLA
        </h1>

        <p class="text-[15px] sm:text-base leading-7 text-[var(--text-secondary)] max-w-[60ch]">
            Catatan di balik estetika visual, pemilihan material cotton fleece heavyweight, dan konsistensi potongan boxy yang menjadi fondasi setiap rilisan DEABLA.
        </p>
    </header>

    <!-- 2. LOOKBOOK DIPTYCH -->
    <section class="py-10 sm:py-14" aria-label="Galeri editorial lookbook">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-stretch">
            <figure class="md:col-span-7 flex flex-col gap-3">
                <div class="aspect-[4/5] sm:aspect-[4/3] w-full rounded-[16px] overflow-hidden border border-[var(--border-subtle)] bg-[var(--bg-surface)]">
                    <img src="{{ asset('images/blog-banner.webp') }}"
                         alt="Editorial lookbook dua model mengenakan DEABLA Zip Hoodie di tangga beton"
                         width="900"
                         height="1200"
                         fetchpriority="high"
                         class="w-full h-full object-cover object-top">
                </div>
                <figcaption class="font-mono-data text-xs text-[var(--text-muted)]">
                    Lookbook 2025/2026: siluet boxy di ruang beton
                </figcaption>
            </figure>

            <figure class="md:col-span-5 flex flex-col gap-3">
                <div class="aspect-[4/5] md:aspect-auto md:flex-1 w-full rounded-[16px] overflow-hidden border border-[var(--border-subtle)] bg-[var(--bg-surface)]">
                    <img src="{{ asset('images/repantangga.webp') }}"
                         alt="Detail potongan bahu boxy dan kupluk double-layer DEABLA Zip Hoodie"
                         width="900"
                         height="1200"
                         loading="lazy"
                         class="w-full h-full object-cover object-center">
                </div>
                <figcaption class="font-mono-data text-xs text-[var(--text-muted)]">
                    Detail jatuhnya bahu dan kupluk double-layer
                </figcaption>
            </figure>
        </div>
    </section>

    <!-- 3. PHILOSOPHY READING GRID -->
    <section class="py-12 border-t border-[var(--border-subtle)] grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
        <aside class="lg:col-span-4 lg:sticky lg:top-24 space-y-3">
            <span class="care-tag">MOTTO BRAND</span>
            <blockquote class="border-l-2 border-[var(--accent-ink)] pl-4 py-1 text-base font-medium leading-7 text-[var(--text-primary)]">
                "Wear your style, own with your story. DBLA for DEABLA, kualitas 310 GSM berbicara lewat ketahanan."
            </blockquote>
        </aside>

        <div class="lg:col-span-8 space-y-5 max-w-[62ch]">
            <h2 class="font-display text-2xl sm:text-3xl font-medium tracking-[-0.02em] text-[var(--text-primary)]">
                Awal mula dan standar material 310 GSM
            </h2>

            <p class="text-[15px] sm:text-base leading-7 text-[var(--text-secondary)]">
                DEABLA lahir dari fokus sederhana terhadap kualitas pakaian harian. Di saat banyak produk memilih kain tipis demi menekan biaya produksi, kami menetapkan standar wajib: <strong class="font-medium text-[var(--text-primary)]">cotton fleece 310 GSM</strong> pada artikel utama kami.
            </p>

            <p class="text-[15px] sm:text-base leading-7 text-[var(--text-secondary)]">
                Gramasi 310 GSM membuat struktur hoodie tetap kokoh, tidak mudah susut setelah pencucian rutin, memberi kehangatan yang pas, serta mempertahankan bentuk potongan boxy oversized agar terlihat rapi saat dikenakan.
            </p>
        </div>
    </section>

    <!-- 4. MATERIAL & NEXT DROP ASYMMETRIC SPLIT -->
    <section class="py-12 border-t border-[var(--border-subtle)] grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

        <!-- Left: Cotton Fleece 310 GSM -->
        <div class="lg:col-span-7 rounded-[16px] border border-[var(--border-subtle)] bg-[var(--bg-surface)] p-6 sm:p-8 flex flex-col sm:flex-row gap-6 items-center">
            <div class="w-full sm:w-48 aspect-[4/5] rounded-[12px] overflow-hidden border border-[var(--border-subtle)] bg-[var(--bg-raised)] shrink-0 flex items-center justify-center p-3">
                <img src="{{ asset('images/Love%20Bombing.webp') }}"
                     alt="Foto studio DEABLA Zip Hoodie Cotton Fleece 310 GSM"
                     width="703"
                     height="1247"
                     loading="lazy"
                     class="w-full h-full object-contain">
            </div>

            <div class="space-y-4 flex-1">
                <span class="care-tag">MATERIAL STANDARD</span>
                <h3 class="font-display text-xl sm:text-2xl font-medium text-[var(--text-primary)]">
                    Cotton Fleece 310 GSM
                </h3>
                <p class="text-sm leading-6 text-[var(--text-secondary)]">
                    Anyaman kain padat, lembut di bagian dalam, dan tidak mudah berbulu. Bagian kupluk (hood) dijahit double-layer agar berdiri tegap tanpa mudah jatuh.
                </p>
                <div class="pt-1">
                    <a href="{{ url('/#produk-flagship') }}"
                       class="btn-secondary inline-flex items-center px-4 text-sm font-medium">
                        Lihat di katalog
                    </a>
                </div>
            </div>
        </div>

        <!-- Right: Soft Wool Knitwear Series (Coming Soon) -->
        <div class="lg:col-span-5 rounded-[16px] border border-[var(--border-strong)] bg-[var(--bg-raised)] p-6 sm:p-8 flex flex-col justify-between gap-6">
            <div class="space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <span class="care-tag">COMING SOON / DROP 02</span>
                    <span class="font-mono-data text-xs text-[var(--accent-ink)]">Knitwear</span>
                </div>

                <div>
                    <h3 class="font-display text-xl sm:text-2xl font-medium text-[var(--text-primary)]">
                        Soft Wool Knitwear Series
                    </h3>
                    <p class="font-mono-data text-xs text-[var(--text-muted)] mt-1">
                        Dalam pengembangan produksi
                    </p>
                </div>

                <p class="text-sm leading-6 text-[var(--text-secondary)]">
                    Koleksi rajut berikutnya memadukan benang soft acrylic wool dengan rajutan rapat agar hangat di udara dingin, tetap breathable, dan nyaman langsung di kulit.
                </p>
            </div>

            <div class="pt-4 border-t border-[var(--border-subtle)]">
                <a href="https://www.instagram.com/deablacenterr.id"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn-secondary w-full inline-flex items-center justify-center px-4 text-sm font-medium">
                    Pantau jadwal rilis di Instagram
                </a>
            </div>
        </div>

    </section>

    <!-- 5. CLOSING STRIP -->
    <section class="pt-10 border-t border-[var(--border-subtle)] flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div class="space-y-2 max-w-[54ch]">
            <h2 class="font-display text-xl sm:text-2xl font-medium text-[var(--text-primary)]">
                Dibuat untuk tahan lama
            </h2>
            <p class="text-sm leading-6 text-[var(--text-secondary)]">
                Setiap artikel DEABLA dirancang melewati tren musiman sebagai pakaian harian yang tangguh dan konsisten.
            </p>
        </div>

        <a href="{{ url('/') }}"
           class="btn-primary inline-flex items-center justify-center px-5 text-sm font-medium shrink-0">
            Lihat katalog Drop 01
        </a>
    </section>

</article>
@endsection
