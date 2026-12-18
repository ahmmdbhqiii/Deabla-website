<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="DEABLACENTERR.ID (DEABLA) - Toko resmi streetwear heavyweight 310 GSM asal Bekasi. Koleksi boxy zip hoodie, lookbook editorial, dan pemesanan langsung.">

    <title>@yield('title', 'DEABLA | Official Streetwear Store')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

    <script>
        (function () {
            try {
                if (localStorage.getItem('deabla_theme') === 'light') {
                    document.documentElement.classList.add('theme-light');
                }
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500&family=Space+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full antialiased selection:bg-[#C22A72] selection:text-white flex flex-col overflow-x-hidden"
      x-data="{
          isLight: document.documentElement.classList.contains('theme-light'),
          mobileMenuOpen: false,
          toggleTheme() {
              this.isLight = !this.isLight;
              document.documentElement.classList.toggle('theme-light', this.isLight);
              try {
                  localStorage.setItem('deabla_theme', this.isLight ? 'light' : 'dark');
              } catch (e) {}
          }
      }">

    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:px-4 focus:py-2.5 focus:rounded-[10px] focus:bg-[#C22A72] focus:text-white focus:text-sm focus:font-medium">
        Lewati ke konten utama
    </a>

    <header class="sticky top-0 z-50 w-full backdrop-blur-md border-b border-[var(--border-subtle)]"
            style="background-color: var(--header-bg);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <a href="{{ url('/') }}"
                   class="inline-flex items-center gap-3 min-h-[44px] pr-2 text-[var(--text-primary)]">
                    <img src="{{ asset('images/logo.webp') }}"
                         alt="Logo DEABLA"
                         width="36"
                         height="36"
                         class="h-9 w-9 object-contain deabla-logo-mark shrink-0">
                    <div class="flex flex-col leading-none">
                        <span class="font-display text-base font-semibold tracking-[-0.02em] whitespace-nowrap">
                            DEABLA<span class="text-[var(--accent-ink)]">.</span>
                        </span>
                        <span class="font-mono-data text-[11px] text-[var(--text-muted)] mt-1 whitespace-nowrap">
                            DEABLACENTERR.ID
                        </span>
                    </div>
                </a>

                <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-1">
                    <a href="{{ url('/') }}"
                       @if(request()->is('/')) aria-current="page" @endif
                       class="min-h-[44px] px-4 inline-flex items-center rounded-[10px] text-sm font-medium transition-colors duration-150 {{ request()->is('/') ? 'bg-[var(--bg-raised)] text-[var(--text-primary)] border border-[var(--border-subtle)]' : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)] hover:bg-[var(--bg-surface)]' }}">
                        Katalog
                    </a>
                    <a href="{{ url('/blog') }}"
                       @if(request()->is('blog*')) aria-current="page" @endif
                       class="min-h-[44px] px-4 inline-flex items-center rounded-[10px] text-sm font-medium transition-colors duration-150 {{ request()->is('blog*') ? 'bg-[var(--bg-raised)] text-[var(--text-primary)] border border-[var(--border-subtle)]' : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)] hover:bg-[var(--bg-surface)]' }}">
                        Jurnal
                    </a>
                    <a href="{{ url('/contact') }}"
                       @if(request()->is('contact*')) aria-current="page" @endif
                       class="min-h-[44px] px-4 inline-flex items-center rounded-[10px] text-sm font-medium transition-colors duration-150 {{ request()->is('contact*') ? 'bg-[var(--bg-raised)] text-[var(--text-primary)] border border-[var(--border-subtle)]' : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)] hover:bg-[var(--bg-surface)]' }}">
                        Pesan
                    </a>
                </nav>

                <div class="flex items-center gap-2 sm:gap-3">
                    <button type="button"
                            @click="toggleTheme()"
                            :aria-label="isLight ? 'Aktifkan mode gelap' : 'Aktifkan mode terang'"
                            class="min-h-[44px] px-3 rounded-[10px] border border-[var(--border-subtle)] bg-[var(--bg-surface)] hover:bg-[var(--bg-raised)] text-sm font-medium text-[var(--text-primary)] inline-flex items-center gap-2 transition-colors duration-150">
                        <svg x-show="!isLight"
                             aria-hidden="true"
                             class="w-4 h-4 text-[var(--text-secondary)] shrink-0"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.5"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <circle cx="12" cy="12" r="4"></circle>
                            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path>
                        </svg>
                        <svg x-show="isLight"
                             x-cloak
                             aria-hidden="true"
                             class="w-4 h-4 text-[var(--text-secondary)] shrink-0"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.5"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
                        </svg>
                        <span class="hidden sm:inline" x-text="isLight ? 'Gelap' : 'Terang'">Terang</span>
                    </button>

                    <a href="{{ url('/contact') }}"
                       class="hidden sm:inline-flex btn-primary items-center justify-center px-4 text-sm font-medium whitespace-nowrap">
                        Pesan Hoodie
                    </a>

                    <button type="button"
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            :aria-expanded="mobileMenuOpen.toString()"
                            aria-controls="mobile-nav"
                            aria-label="Buka menu navigasi"
                            class="md:hidden min-h-[44px] min-w-[44px] rounded-[10px] border border-[var(--border-subtle)] bg-[var(--bg-surface)] text-[var(--text-primary)] inline-flex items-center justify-center transition-colors duration-150">
                        <svg x-show="!mobileMenuOpen"
                             aria-hidden="true"
                             class="w-4 h-4"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.5"
                             stroke-linecap="round">
                            <path d="M4 7h16M4 12h16M4 17h16"></path>
                        </svg>
                        <svg x-show="mobileMenuOpen"
                             x-cloak
                             aria-hidden="true"
                             class="w-4 h-4"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.5"
                             stroke-linecap="round">
                            <path d="M18 6L6 18M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <nav id="mobile-nav"
             aria-label="Navigasi seluler"
             x-show="mobileMenuOpen"
             x-cloak
             @keydown.escape.window="mobileMenuOpen = false"
             class="md:hidden border-t border-[var(--border-subtle)] bg-[var(--bg-surface)]">
            <div class="max-w-7xl mx-auto px-4 py-3 flex flex-col gap-1">
                <a href="{{ url('/') }}"
                   @click="mobileMenuOpen = false"
                   @if(request()->is('/')) aria-current="page" @endif
                   class="min-h-[44px] px-3 rounded-[10px] flex items-center justify-between text-sm font-medium {{ request()->is('/') ? 'bg-[var(--bg-raised)] text-[var(--text-primary)]' : 'text-[var(--text-secondary)]' }}">
                    <span>Katalog</span>
                    <span class="font-mono-data text-xs text-[var(--text-muted)]">01</span>
                </a>
                <a href="{{ url('/blog') }}"
                   @click="mobileMenuOpen = false"
                   @if(request()->is('blog*')) aria-current="page" @endif
                   class="min-h-[44px] px-3 rounded-[10px] flex items-center justify-between text-sm font-medium {{ request()->is('blog*') ? 'bg-[var(--bg-raised)] text-[var(--text-primary)]' : 'text-[var(--text-secondary)]' }}">
                    <span>Jurnal</span>
                    <span class="font-mono-data text-xs text-[var(--text-muted)]">02</span>
                </a>
                <a href="{{ url('/contact') }}"
                   @click="mobileMenuOpen = false"
                   @if(request()->is('contact*')) aria-current="page" @endif
                   class="min-h-[44px] px-3 rounded-[10px] flex items-center justify-between text-sm font-medium {{ request()->is('contact*') ? 'bg-[var(--bg-raised)] text-[var(--text-primary)]' : 'text-[var(--text-secondary)]' }}">
                    <span>Pesan</span>
                    <span class="font-mono-data text-xs text-[var(--text-muted)]">03</span>
                </a>
            </div>
        </nav>
    </header>

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-[var(--border-subtle)] bg-[var(--bg-deep)] mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-5 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.webp') }}"
                             alt="Logo DEABLA"
                             width="36"
                             height="36"
                             class="h-9 w-9 object-contain deabla-logo-mark">
                        <span class="font-display text-lg font-semibold tracking-[-0.02em] text-[var(--text-primary)]">
                            DEABLACENTERR<span class="text-[var(--accent-ink)]">.ID</span>
                        </span>
                    </div>
                    <p class="text-sm leading-6 text-[var(--text-secondary)] max-w-[44ch]">
                        Koleksi streetwear boxy heavyweight 310 GSM asal Bekasi. Dirancang untuk struktur yang kokoh dan pemakaian jangka panjang.
                    </p>
                    <div>
                        <a href="https://www.instagram.com/deablacenterr.id"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn-secondary inline-flex items-center gap-2 px-4 text-sm font-medium">
                            <span>Instagram @deablacenterr.id</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-3 space-y-3">
                    <h2 class="text-sm font-medium text-[var(--text-primary)]">Navigasi</h2>
                    <ul class="space-y-2 text-sm text-[var(--text-secondary)]">
                        <li>
                            <a href="{{ url('/') }}" class="inline-flex min-h-[44px] items-center hover:text-[var(--text-primary)] transition-colors duration-150">
                                Katalog Drop 01
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/blog') }}" class="inline-flex min-h-[44px] items-center hover:text-[var(--text-primary)] transition-colors duration-150">
                                Jurnal Material
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/contact') }}" class="inline-flex min-h-[44px] items-center hover:text-[var(--text-primary)] transition-colors duration-150">
                                Formulir Pesanan
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="lg:col-span-4 space-y-3">
                    <h2 class="text-sm font-medium text-[var(--text-primary)]">Informasi Toko</h2>
                    <div class="rounded-[12px] border border-[var(--border-subtle)] bg-[var(--bg-surface)] p-5 space-y-2">
                        <p class="text-sm font-medium text-[var(--text-primary)]">Bekasi, Indonesia</p>
                        <p class="text-sm leading-6 text-[var(--text-secondary)]">
                            Konfirmasi pesanan dan pertanyaan ukuran dilayani melalui WhatsApp resmi serta Instagram DM.
                        </p>
                        <div class="pt-1">
                            <a href="{{ route('admin.login') }}"
                               class="inline-flex min-h-[44px] items-center text-sm text-[var(--text-muted)] hover:text-[var(--text-primary)] transition-colors duration-150">
                                Portal Admin
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-[var(--border-subtle)] mt-10 pt-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <p class="text-xs text-[var(--text-muted)]">
                    &copy; {{ date('Y') }} DEABLACENTERR.ID. Seluruh hak cipta dilindungi.
                </p>
                <span class="care-tag">310 GSM Cotton Fleece / Bekasi, ID</span>
            </div>
        </div>
    </footer>

</body>
</html>
