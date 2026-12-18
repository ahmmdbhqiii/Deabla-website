@extends('layouts.app')

@section('title', 'DEABLA | Heavyweight Streetwear 310 GSM')

@php
    $flagship = $products->first();
    $displayName = $flagship?->name ?? 'DEABLA Zip Hoodie - Love Bombing';
    $displayPrice = (int) ($flagship?->price ?? 350000);
    $displayStock = (int) ($flagship?->stock ?? 0);
    $flagshipImage = $flagship?->image ?? 'Love Bombing.webp';
@endphp

@section('content')
<div x-data="{
        currentIndex: 0,
        slides: [
            {
                image: '{{ asset('images/hero-banner.webp') }}',
                title: 'New Drop 2026',
                subtitle: 'Love Bombing Zip Hoodie',
                alt: 'Dua model mengenakan DEABLA Zip Hoodie Love Bombing hitam di area parkir beton',
                fit: 'cover-top'
            },
            {
                image: '{{ asset('images/Love%20Bombing.webp') }}',
                title: 'Studio Detail',
                subtitle: 'Heavyweight Cotton Fleece 310 GSM',
                alt: 'Foto produk studio DEABLA Zip Hoodie Love Bombing tampak depan dan belakang',
                fit: 'cover-center'
            },
            {
                image: '{{ asset('images/blog-banner.webp') }}',
                title: 'Editorial Look',
                subtitle: 'Signature Streetwear Style',
                alt: 'Editorial lookbook dua model mengenakan DEABLA Zip Hoodie di tangga semen',
                fit: 'cover-top'
            }
        ],
        autoplayTimer: null,
        isPaused: false,
        hoverPaused: false,
        reducedMotion: false,
        startAutoplay() {
            if (this.autoplayTimer) {
                clearInterval(this.autoplayTimer);
                this.autoplayTimer = null;
            }
            if (this.reducedMotion || this.isPaused) {
                return;
            }
            this.autoplayTimer = setInterval(() => {
                if (!this.isPaused && !this.hoverPaused) {
                    this.currentIndex = (this.currentIndex + 1) % this.slides.length;
                }
            }, 3600);
        },
        resetAutoplay() {
            if (!this.reducedMotion && !this.isPaused) {
                this.startAutoplay();
            }
        },
        nextSlide() {
            this.currentIndex = (this.currentIndex + 1) % this.slides.length;
            this.resetAutoplay();
        },
        prevSlide() {
            this.currentIndex = (this.currentIndex - 1 + this.slides.length) % this.slides.length;
            this.resetAutoplay();
        },
        goToSlide(index) {
            this.currentIndex = index;
            this.resetAutoplay();
        },
        toggleAutoplay() {
            this.isPaused = !this.isPaused;
            if (this.isPaused) {
                if (this.autoplayTimer) {
                    clearInterval(this.autoplayTimer);
                    this.autoplayTimer = null;
                }
            } else {
                this.reducedMotion = false;
                this.startAutoplay();
            }
        },
        destroy() {
            if (this.autoplayTimer) {
                clearInterval(this.autoplayTimer);
                this.autoplayTimer = null;
            }
        },
        galleryIndex: 0,
        gallery: [
            {
                image: '{{ asset('images/' . rawurlencode($flagshipImage)) }}',
                label: 'Studio Flat-Lay',
                alt: 'Foto produk studio DEABLA Zip Hoodie Love Bombing tampak depan dan belakang',
                fit: 'contain',
                width: 703,
                height: 1247
            },
            {
                image: '{{ asset('images/hero-banner.webp') }}',
                label: 'On-Body Depan',
                alt: 'Model mengenakan DEABLA Zip Hoodie Love Bombing tampak depan dan belakang',
                fit: 'cover',
                width: 900,
                height: 1200
            },
            {
                image: '{{ asset('images/blog-banner.webp') }}',
                label: 'On-Body Tangga',
                alt: 'Foto editorial pemakaian DEABLA Zip Hoodie di tangga beton',
                fit: 'cover',
                width: 900,
                height: 1200
            },
            {
                image: '{{ asset('images/o.webp') }}',
                label: 'Detail Grafis',
                alt: 'Detail sablon belakang dan ritsleting DEABLA Zip Hoodie saat dikenakan',
                fit: 'cover',
                width: 900,
                height: 1200
            }
        ],
        activeTab: 'specs',
        selectedSize: 'L',
        sizes: [
            { code: 'M', chest: '58 cm', length: '70 cm' },
            { code: 'L', chest: '61 cm', length: '72 cm' },
            { code: 'XL', chest: '64 cm', length: '75 cm' },
            { code: 'XXL', chest: '67 cm', length: '78 cm' }
        ],
        savedWishlist: false,
        init() {
            try {
                this.savedWishlist = localStorage.getItem('deabla_saved_drop01') === '1';
            } catch (e) {}

            try {
                this.reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            } catch (e) {}

            if (!this.reducedMotion) {
                this.startAutoplay();
            }
        },
        toggleSaved() {
            this.savedWishlist = !this.savedWishlist;
            try {
                localStorage.setItem('deabla_saved_drop01', this.savedWishlist ? '1' : '0');
            } catch (e) {}
        }
     }">

    <!-- 1. 3-PHOTO 3D COVERFLOW HERO & EDITORIAL SPEC STRIP -->
    <section class="relative pt-8 sm:pt-12 pb-14 sm:pb-16 overflow-x-clip">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Stage Carousel 3D Coverflow (3 Foto Ikonik DEABLA) -->
            <div class="space-y-5"
                 role="region"
                 aria-roledescription="carousel"
                 aria-label="DEABLA Official Lookbook"
                 @mouseenter="hoverPaused = true"
                 @mouseleave="hoverPaused = false"
                 @keydown.arrow-left.prevent="prevSlide()"
                 @keydown.arrow-right.prevent="nextSlide()">

                <div class="relative w-full max-w-4xl mx-auto h-[360px] sm:h-[470px] flex items-center justify-center">
                    <template x-for="(slide, index) in slides" :key="index">
                        <button type="button"
                                @click="goToSlide(index)"
                                :aria-label="'Tampilkan slide ' + slide.title + ': ' + slide.subtitle"
                                :aria-current="index === currentIndex ? 'true' : 'false'"
                                class="absolute transition-[transform,opacity,filter] duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] will-change-transform focus-visible:outline-2"
                                :class="{
                                    'scale-100 opacity-100 z-30 translate-x-0 blur-0': index === currentIndex,
                                    'scale-75 opacity-45 z-10 -translate-x-[58%] sm:-translate-x-[70%] blur-[3px] grayscale-[25%]': index === (currentIndex - 1 + slides.length) % slides.length,
                                    'scale-75 opacity-45 z-10 translate-x-[58%] sm:translate-x-[70%] blur-[3px] grayscale-[25%]': index === (currentIndex + 1) % slides.length
                                }">
                            <div class="w-[244px] sm:w-[336px] aspect-[4/5] rounded-[16px] overflow-hidden border bg-[var(--bg-surface)] relative text-left"
                                 :class="index === currentIndex ? 'border-[var(--border-strong)] shadow-2xl' : 'border-[var(--border-subtle)]'">
                                <img :src="slide.image"
                                     :alt="slide.alt"
                                     width="900"
                                     height="1200"
                                     :fetchpriority="index === 0 ? 'high' : 'auto'"
                                     :class="slide.fit === 'cover-center' ? 'object-cover object-center' : 'object-cover object-top'"
                                     class="w-full h-full">

                                <div class="absolute inset-0 bg-[#0D0D0F]/55 transition-opacity duration-500 pointer-events-none"
                                     :class="index === currentIndex ? 'opacity-0' : 'opacity-45'"></div>

                                <div x-show="index === currentIndex"
                                     class="absolute top-3.5 left-3.5 z-30 bg-[#111113]/85 text-[#EA6DA7] border border-white/15 backdrop-blur-sm rounded-[6px] px-2.5 py-1 font-mono-data text-[11px] font-medium">
                                    <span x-text="slide.title">New Drop 2026</span>
                                </div>
                            </div>
                        </button>
                    </template>

                    <button type="button"
                            @click="prevSlide()"
                            aria-label="Foto lookbook sebelumnya"
                            class="absolute left-1 sm:left-4 top-1/2 -translate-y-1/2 z-40 min-w-[44px] min-h-[44px] rounded-[10px] border border-[var(--border-strong)] bg-[var(--bg-page)]/85 backdrop-blur-sm hover:bg-[var(--accent-solid)] hover:text-white hover:border-transparent text-[var(--text-primary)] inline-flex items-center justify-center transition-colors duration-150">
                        <svg aria-hidden="true" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 18l-6-6 6-6"></path>
                        </svg>
                    </button>

                    <button type="button"
                            @click="nextSlide()"
                            aria-label="Foto lookbook berikutnya"
                            class="absolute right-1 sm:right-4 top-1/2 -translate-y-1/2 z-40 min-w-[44px] min-h-[44px] rounded-[10px] border border-[var(--border-strong)] bg-[var(--bg-page)]/85 backdrop-blur-sm hover:bg-[var(--accent-solid)] hover:text-white hover:border-transparent text-[var(--text-primary)] inline-flex items-center justify-center transition-colors duration-150">
                        <svg aria-hidden="true" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 18l6-6-6-6"></path>
                        </svg>
                    </button>
                </div>

                <!-- Caption, 3 Indicator Dots & Pause/Play Control -->
                <div class="flex flex-col items-center justify-center text-center gap-2">
                    <div class="space-y-0.5">
                        <p class="font-mono-data text-xs text-[var(--accent-ink)]"
                           x-text="slides[currentIndex].subtitle">Love Bombing Zip Hoodie</p>
                        <p class="font-display text-sm font-medium tracking-tight text-[var(--text-primary)]">
                            DEABLA Official Lookbook
                        </p>
                    </div>

                    <div class="flex items-center justify-center gap-3">
                        <div class="flex items-center justify-center" role="group" aria-label="Pilih slide lookbook">
                            <template x-for="(slide, index) in slides" :key="index">
                                <button type="button"
                                        @click="goToSlide(index)"
                                        :aria-label="'Slide ' + (index + 1) + ': ' + slide.title"
                                        :aria-pressed="(currentIndex === index).toString()"
                                        class="min-h-[44px] px-1.5 inline-flex items-center justify-center">
                                    <span class="h-2 rounded-full transition-[width,background-color] duration-300"
                                          :class="currentIndex === index ? 'w-9 bg-[var(--accent-solid)]' : 'w-2.5 bg-[var(--border-strong)] hover:bg-[var(--text-secondary)]'"></span>
                                </button>
                            </template>
                        </div>

                        <button type="button"
                                @click="toggleAutoplay()"
                                :aria-pressed="isPaused.toString()"
                                class="min-h-[44px] px-3 rounded-[10px] border border-[var(--border-subtle)] bg-[var(--bg-surface)] hover:bg-[var(--bg-raised)] text-[var(--text-secondary)] hover:text-[var(--text-primary)] font-mono-data text-xs inline-flex items-center gap-1.5 transition-colors duration-150">
                            <svg x-show="!isPaused && !reducedMotion" aria-hidden="true" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10 4H6v16h4V4zM18 4h-4v16h4V4z"></path>
                            </svg>
                            <svg x-show="isPaused || reducedMotion" x-cloak aria-hidden="true" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="6 4 20 12 6 20 6 4"></polygon>
                            </svg>
                            <span x-text="(isPaused || reducedMotion) ? 'Putar' : 'Jeda'">Jeda</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Editorial Spec & CTA Strip -->
            <div class="mt-8 sm:mt-10 pt-8 border-t border-[var(--border-subtle)] grid grid-cols-1 lg:grid-cols-12 gap-8 items-end animate-enter">
                <div class="lg:col-span-7 space-y-4">
                    <div>
                        <span class="care-tag">DROP 01 / DBL-LB01 / 310 GSM</span>
                    </div>

                    <h1 class="font-display text-[clamp(2rem,4vw,3.25rem)] font-medium leading-[1.06] tracking-[-0.025em] text-[var(--text-primary)]">
                        Zip hoodie boxy 310 GSM untuk karakter harian
                    </h1>

                    <p class="text-[15px] sm:text-base leading-7 text-[var(--text-secondary)] max-w-[54ch]">
                        Koleksi perdana DEABLA Love Bombing memadukan siluet boxy oversized dengan kain cotton fleece 310 GSM yang kaku, kupluk double-layer yang tegap, serta sablon high-density.
                    </p>

                    <p class="font-mono-data text-xs sm:text-sm text-[var(--text-muted)]">
                        Wear your style, own with your story. DBLA for DEABLA
                    </p>
                </div>

                <div class="lg:col-span-5 space-y-5">
                    <dl class="grid grid-cols-2 sm:grid-cols-3 gap-4 pb-5 border-b border-[var(--border-subtle)]">
                        <div>
                            <dt class="text-xs text-[var(--text-muted)]">Harga resmi</dt>
                            <dd class="font-mono-data text-sm sm:text-base font-medium text-[var(--text-primary)] mt-1">
                                Rp {{ number_format($displayPrice, 0, ',', '.') }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs text-[var(--text-muted)]">Ketersediaan</dt>
                            <dd class="font-mono-data text-sm sm:text-base font-medium mt-1"
                                style="color: {{ $displayStock > 0 ? 'var(--positive)' : 'var(--negative)' }};">
                                {{ $displayStock > 0 ? $displayStock . ' pcs siap' : 'Stok habis' }}
                            </dd>
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <dt class="text-xs text-[var(--text-muted)]">Ukuran</dt>
                            <dd class="font-mono-data text-sm sm:text-base font-medium text-[var(--text-primary)] mt-1">
                                M, L, XL, XXL
                            </dd>
                        </div>
                    </dl>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="#produk-flagship"
                           class="btn-primary inline-flex items-center justify-center px-5 text-sm font-medium">
                            Lihat detail Love Bombing
                        </a>
                        <a href="{{ url('/contact') }}"
                           class="btn-secondary inline-flex items-center justify-center px-5 text-sm font-medium">
                            Langsung pesan
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- 2. PRODUCT INSPECTION SHEET -->
    <section id="produk-flagship" class="py-16 sm:py-24 border-t border-[var(--border-subtle)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="space-y-3">
                    <span class="care-tag">PRODUCT SHEET / DBL-LB01</span>
                    <h2 class="font-display text-[clamp(1.75rem,3vw,2.35rem)] font-medium leading-[1.12] tracking-[-0.02em] text-[var(--text-primary)]">
                        Detail produk dan spesifikasi
                    </h2>
                </div>
                <p class="text-sm text-[var(--text-secondary)] max-w-[44ch]">
                    Periksa tampilan studio, foto pemakaian, konstruksi kain, dan panduan ukuran sebelum mengisi nota pesanan.
                </p>
            </div>

            <div class="rounded-[16px] border border-[var(--border-subtle)] bg-[var(--bg-surface)] p-5 sm:p-8 lg:p-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

                    <!-- Kolom Kiri: Galeri Produk -->
                    <div class="lg:col-span-6 space-y-4">
                        <div class="aspect-[4/5] w-full rounded-[12px] overflow-hidden border border-[var(--border-subtle)] bg-[var(--bg-raised)] flex items-center justify-center">
                            <img src="{{ asset('images/' . rawurlencode($flagshipImage)) }}"
                                 :src="gallery[galleryIndex].image"
                                 :alt="gallery[galleryIndex].alt"
                                 :width="gallery[galleryIndex].width"
                                 :height="gallery[galleryIndex].height"
                                 loading="lazy"
                                 :class="gallery[galleryIndex].fit === 'contain' ? 'object-contain p-4 sm:p-6' : 'object-cover object-top'"
                                 class="w-full h-full">
                        </div>

                        <div class="grid grid-cols-4 gap-3" role="group" aria-label="Pilih sudut pandang produk">
                            <template x-for="(item, idx) in gallery" :key="idx">
                                <button type="button"
                                        @click="galleryIndex = idx"
                                        :aria-label="'Lihat ' + item.label"
                                        :aria-pressed="(galleryIndex === idx).toString()"
                                        :class="galleryIndex === idx ? 'border-[var(--accent-ink)]' : 'border-[var(--border-subtle)] opacity-70 hover:opacity-100'"
                                        class="min-h-[64px] h-20 rounded-[8px] overflow-hidden border bg-[var(--bg-raised)] transition-opacity duration-150">
                                    <img :src="item.image"
                                         :alt="item.label"
                                         :width="item.width"
                                         :height="item.height"
                                         loading="lazy"
                                         :class="item.fit === 'contain' ? 'object-contain p-1' : 'object-cover object-top'"
                                         class="w-full h-full">
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Spesifikasi & Size Chart -->
                    <div class="lg:col-span-6 space-y-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <span class="care-tag">DROP 01 / FLAGSHIP</span>
                            <div class="inline-flex items-center gap-2 text-xs font-mono-data">
                                <span class="w-2 h-2 rounded-full"
                                      style="background-color: {{ $displayStock > 0 ? 'var(--positive)' : 'var(--negative)' }};"></span>
                                <span style="color: {{ $displayStock > 0 ? 'var(--positive)' : 'var(--negative)' }};">
                                    {{ $displayStock > 0 ? 'Ready stock: ' . $displayStock . ' pcs' : 'Habis / Sold out' }}
                                </span>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <h3 class="font-display text-2xl sm:text-3xl font-medium tracking-[-0.02em] text-[var(--text-primary)]">
                                {{ $displayName }}
                            </h3>
                            <p class="font-mono-data text-2xl font-medium text-[var(--accent-ink)]">
                                Rp {{ number_format($displayPrice, 0, ',', '.') }}
                            </p>
                        </div>

                        <!-- Tab Switcher -->
                        <div class="flex items-center gap-2 border-b border-[var(--border-subtle)] pb-3" role="tablist" aria-label="Informasi produk">
                            <button type="button"
                                    role="tab"
                                    id="tab-specs"
                                    aria-controls="panel-specs"
                                    :aria-selected="(activeTab === 'specs').toString()"
                                    @click="activeTab = 'specs'"
                                    :class="activeTab === 'specs' ? 'bg-[#C22A72] text-white border-transparent' : 'bg-[var(--bg-raised)] text-[var(--text-secondary)] border-[var(--border-subtle)] hover:text-[var(--text-primary)]'"
                                    class="min-h-[44px] px-4 rounded-[10px] border text-sm font-medium transition-colors duration-150">
                                Spesifikasi
                            </button>
                            <button type="button"
                                    role="tab"
                                    id="tab-size"
                                    aria-controls="panel-size"
                                    :aria-selected="(activeTab === 'size').toString()"
                                    @click="activeTab = 'size'"
                                    :class="activeTab === 'size' ? 'bg-[#C22A72] text-white border-transparent' : 'bg-[var(--bg-raised)] text-[var(--text-secondary)] border-[var(--border-subtle)] hover:text-[var(--text-primary)]'"
                                    class="min-h-[44px] px-4 rounded-[10px] border text-sm font-medium transition-colors duration-150">
                                Panduan ukuran
                            </button>
                        </div>

                        <!-- Tab 1: Spesifikasi -->
                        <div id="panel-specs"
                             role="tabpanel"
                             aria-labelledby="tab-specs"
                             x-show="activeTab === 'specs'">
                            <dl class="divide-y divide-[var(--border-subtle)] border-b border-[var(--border-subtle)] text-sm">
                                <div class="py-3 grid grid-cols-12 gap-3">
                                    <dt class="col-span-4 text-[var(--text-muted)]">Material</dt>
                                    <dd class="col-span-8 text-[var(--text-primary)] font-medium">Heavyweight Cotton Fleece 310 GSM</dd>
                                </div>
                                <div class="py-3 grid grid-cols-12 gap-3">
                                    <dt class="col-span-4 text-[var(--text-muted)]">Kupluk</dt>
                                    <dd class="col-span-8 text-[var(--text-primary)]">Double-layer hood, tegap berdiri</dd>
                                </div>
                                <div class="py-3 grid grid-cols-12 gap-3">
                                    <dt class="col-span-4 text-[var(--text-muted)]">Sablon</dt>
                                    <dd class="col-span-8 text-[var(--text-primary)]">High-density screenprinting, tahan retak</dd>
                                </div>
                                <div class="py-3 grid grid-cols-12 gap-3">
                                    <dt class="col-span-4 text-[var(--text-muted)]">Potongan</dt>
                                    <dd class="col-span-8 text-[var(--text-primary)]">Modern boxy oversized cut</dd>
                                </div>
                                <div class="py-3 grid grid-cols-12 gap-3">
                                    <dt class="col-span-4 text-[var(--text-muted)]">Pengiriman</dt>
                                    <dd class="col-span-8 text-[var(--text-primary)]">Bekasi, Indonesia</dd>
                                </div>
                            </dl>
                        </div>

                        <!-- Tab 2: Panduan Ukuran -->
                        <div id="panel-size"
                             role="tabpanel"
                             aria-labelledby="tab-size"
                             x-show="activeTab === 'size'"
                             x-cloak
                             class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-sm">
                                <thead>
                                    <tr class="border-b border-[var(--border-subtle)] text-xs text-[var(--text-muted)]">
                                        <th class="py-2.5 pr-4 font-medium">Ukuran</th>
                                        <th class="py-2.5 px-4 font-medium">Lebar dada</th>
                                        <th class="py-2.5 pl-4 font-medium">Panjang badan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[var(--border-subtle)] font-mono-data">
                                    <template x-for="item in sizes" :key="item.code">
                                        <tr @click="selectedSize = item.code"
                                            :class="selectedSize === item.code ? 'bg-[var(--accent-soft)] text-[var(--text-primary)]' : 'text-[var(--text-secondary)] hover:bg-[var(--bg-raised)]'"
                                            class="cursor-pointer transition-colors duration-150">
                                            <td class="py-3 pr-4 font-medium" x-text="item.code"></td>
                                            <td class="py-3 px-4" x-text="item.chest"></td>
                                            <td class="py-3 pl-4" x-text="item.length"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pemilih Ukuran Cepat (Selalu Terlihat) -->
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-[var(--text-secondary)] font-medium">Pilih ukuran</span>
                                <span class="font-mono-data text-[var(--text-muted)]"
                                      x-text="sizes.find(s => s.code === selectedSize).chest + ' x ' + sizes.find(s => s.code === selectedSize).length">61 cm x 72 cm</span>
                            </div>
                            <div class="grid grid-cols-4 gap-2.5">
                                <template x-for="item in sizes" :key="item.code">
                                    <button type="button"
                                            @click="selectedSize = item.code"
                                            :aria-pressed="(selectedSize === item.code).toString()"
                                            :class="selectedSize === item.code ? 'border-[var(--accent-ink)] bg-[var(--accent-soft)] text-[var(--text-primary)]' : 'border-[var(--border-subtle)] bg-[var(--bg-raised)] text-[var(--text-secondary)] hover:border-[var(--border-strong)] hover:text-[var(--text-primary)]'"
                                            class="min-h-[44px] rounded-[10px] border font-mono-data text-sm font-medium transition-colors duration-150">
                                        <span x-text="item.code"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- Aksi Utama & Wishlist -->
                        <div class="flex flex-col sm:flex-row gap-3 pt-1">
                            @if($displayStock > 0)
                                <a :href="'{{ url('/contact') }}?size=' + selectedSize + '&product=' + encodeURIComponent(@js($displayName))"
                                   class="btn-primary flex-1 inline-flex items-center justify-center px-5 text-sm font-medium">
                                    <span>Pesan ukuran</span>
                                    <span class="ml-1.5 font-mono-data" x-text="selectedSize">L</span>
                                </a>
                            @else
                                <button type="button"
                                        disabled
                                        class="btn-secondary flex-1 inline-flex items-center justify-center px-5 text-sm font-medium opacity-60">
                                    Stok sementara habis
                                </button>
                            @endif

                            <button type="button"
                                    @click="toggleSaved()"
                                    :aria-pressed="savedWishlist.toString()"
                                    :class="savedWishlist ? 'border-[var(--accent-ink)] text-[var(--accent-ink)]' : ''"
                                    class="btn-secondary inline-flex items-center justify-center gap-2 px-5 text-sm font-medium">
                                <svg aria-hidden="true"
                                     class="w-4 h-4 shrink-0"
                                     viewBox="0 0 24 24"
                                     :fill="savedWishlist ? 'currentColor' : 'none'"
                                     stroke="currentColor"
                                     stroke-width="1.5"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path>
                                </svg>
                                <span x-text="savedWishlist ? 'Tersimpan' : 'Simpan ke wishlist'">Simpan ke wishlist</span>
                            </button>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    @if($products->count() > 1)
    <!-- 2B. KATALOG PRODUK TAMBAHAN -->
    <section class="py-16 sm:py-20 border-t border-[var(--border-subtle)]" aria-label="Koleksi lainnya">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="space-y-2">
                <span class="care-tag">KOLEKSI LAINNYA</span>
                <h2 class="font-display text-2xl sm:text-3xl font-medium tracking-[-0.02em] text-[var(--text-primary)]">
                    Artikel aktif di toko
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($products->slice(1) as $item)
                    <article class="rounded-[16px] border border-[var(--border-subtle)] bg-[var(--bg-surface)] p-5 flex flex-col justify-between gap-5">
                        <div class="space-y-4">
                            <div class="aspect-[4/5] w-full rounded-[12px] overflow-hidden border border-[var(--border-subtle)] bg-[var(--bg-raised)] flex items-center justify-center p-4">
                                <img src="{{ asset('images/' . rawurlencode($item->image)) }}"
                                     alt="{{ $item->name }}"
                                     width="703"
                                     height="1247"
                                     loading="lazy"
                                     class="w-full h-full object-contain">
                            </div>
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-mono-data text-xs text-[var(--text-muted)]">{{ $item->category }}</span>
                                    <span class="font-mono-data text-xs"
                                          style="color: {{ $item->stock > 0 ? 'var(--positive)' : 'var(--negative)' }};">
                                        {{ $item->stock > 0 ? 'Stok ' . $item->stock . ' pcs' : 'Habis' }}
                                    </span>
                                </div>
                                <h3 class="font-display text-lg font-medium text-[var(--text-primary)]">{{ $item->name }}</h3>
                                <p class="font-mono-data text-base font-medium text-[var(--accent-ink)]">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        @if($item->stock > 0)
                            <a href="{{ url('/contact?product=' . urlencode($item->name)) }}"
                               class="btn-primary w-full inline-flex items-center justify-center px-4 text-sm font-medium">
                                Pesan artikel ini
                            </a>
                        @else
                            <button type="button" disabled class="btn-secondary w-full inline-flex items-center justify-center px-4 text-sm font-medium opacity-60">
                                Stok habis
                            </button>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 3. STANDAR PRODUKSI (EDITORIAL LEDGER) -->
    <section class="py-16 sm:py-24 border-t border-[var(--border-subtle)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

            <div class="lg:col-span-4 space-y-3">
                <span class="care-tag">STANDAR PRODUKSI</span>
                <h2 class="font-display text-[clamp(1.75rem,3vw,2.25rem)] font-medium leading-[1.12] tracking-[-0.02em] text-[var(--text-primary)]">
                    Dibuat untuk dipakai lama
                </h2>
                <p class="text-sm leading-6 text-[var(--text-secondary)]">
                    Tiga komitmen dasar di balik setiap potong zip hoodie yang keluar dari gudang kami di Bekasi.
                </p>
            </div>

            <div class="lg:col-span-8 divide-y divide-[var(--border-subtle)] border-t border-b border-[var(--border-subtle)]">
                <div class="py-6 grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-6 items-baseline">
                    <span class="sm:col-span-2 font-mono-data text-sm text-[var(--accent-ink)]">01</span>
                    <h3 class="sm:col-span-4 font-display text-base font-medium text-[var(--text-primary)]">
                        Kain 310 GSM terstruktur
                    </h3>
                    <p class="sm:col-span-6 text-sm leading-6 text-[var(--text-secondary)]">
                        Ketebalan optimal, rajutan rapat, dan menjaga siluet boxy tidak gampang melar meski dicuci rutin.
                    </p>
                </div>

                <div class="py-6 grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-6 items-baseline">
                    <span class="sm:col-span-2 font-mono-data text-sm text-[var(--accent-ink)]">02</span>
                    <h3 class="sm:col-span-4 font-display text-base font-medium text-[var(--text-primary)]">
                        Garansi tukar ukuran 3 hari
                    </h3>
                    <p class="sm:col-span-6 text-sm leading-6 text-[var(--text-secondary)]">
                        Ukuran belum pas saat dicoba? Penukaran ukuran gratis tersedia dalam 3 hari setelah barang diterima.
                    </p>
                </div>

                <div class="py-6 grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-6 items-baseline">
                    <span class="sm:col-span-2 font-mono-data text-sm text-[var(--accent-ink)]">03</span>
                    <h3 class="sm:col-span-4 font-display text-base font-medium text-[var(--text-primary)]">
                        Kemasan berlapis
                    </h3>
                    <p class="sm:col-span-6 text-sm leading-6 text-[var(--text-secondary)]">
                        Setiap pesanan dikemas rapi dari Bekasi dengan kemasan DEABLA dan pelindung ganda selama pengiriman.
                    </p>
                </div>
            </div>

        </div>
    </section>

</div>
@endsection
