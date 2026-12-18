@extends('layouts.app')

@section('title', 'Formulir Pesanan | DEABLA')

@php
    $productsData = $products->map(fn ($item) => [
        'id' => $item->id,
        'name' => $item->name,
        'price' => (int) $item->price,
        'stock' => (int) $item->stock,
    ])->values()->all();
@endphp

@section('content')
<div class="py-10 sm:py-16"
     x-data="{
        openModal: false,
        paymentMethod: 'qris',
        isSubmitting: false,
        orderSaved: false,
        submitError: '',
        orderId: '',
        orderDate: '',
        name: '',
        phone: '',
        product: @js($defaultProduct),
        products: @js($productsData),
        size: @js($initialSize),
        sizes: ['M', 'L', 'XL', 'XXL'],
        address: '',
        errors: {},
        get selectedProductObj() {
            return this.products.find(item => item.name === this.product) || this.products[0] || { name: this.product, price: 350000, stock: 0 };
        },
        get selectedPrice() {
            return Number(this.selectedProductObj?.price || 350000);
        },
        formatRupiah(amount) {
            return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
        },
        async validateAndSubmit() {
            this.errors = {};
            this.submitError = '';

            if (!this.name.trim()) {
                this.errors.name = 'Nama lengkap wajib diisi.';
            }

            if (!this.phone.trim()) {
                this.errors.phone = 'Nomor WhatsApp wajib diisi.';
            } else if (!/^08\d*$/.test(this.phone)) {
                this.errors.phone = 'Nomor WhatsApp harus berupa angka dan wajib berawalan 08.';
            } else if (this.phone.length < 10) {
                this.errors.phone = 'Nomor WhatsApp minimal 10 digit.';
            }

            if (!this.product) {
                this.errors.product = 'Silakan pilih produk terlebih dahulu.';
            }

            if (!this.sizes.includes(this.size)) {
                this.errors.size = 'Pilih salah satu ukuran yang tersedia.';
            }

            if (!this.address.trim()) {
                this.errors.address = 'Alamat pengiriman lengkap wajib diisi.';
            }

            if (Object.keys(this.errors).length > 0 || this.isSubmitting) {
                return;
            }

            this.isSubmitting = true;

            try {
                const response = await fetch('/simpan-order', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        name: this.name.trim(),
                        phone: this.phone.trim(),
                        product: this.product,
                        price: this.selectedPrice,
                        size: this.size,
                        address: this.address.trim(),
                        payment_method: this.paymentMethod
                    })
                });

                const data = await response.json().catch(() => ({}));

                if (!response.ok || !data.success || !data.order_id) {
                    const firstValidationMsg = data.errors ? Object.values(data.errors).flat()[0] : null;
                    throw new Error(firstValidationMsg || data.message || 'Gagal menyimpan pesanan');
                }

                this.orderId = data.order_id;
                const now = new Date();
                this.orderDate = now.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) + ' | ' + now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                this.orderSaved = true;
                this.openModal = true;
            } catch (err) {
                this.submitError = err?.message || 'Gagal menyimpan pesanan ke server. Periksa koneksi Anda lalu coba lagi.';
            } finally {
                this.isSubmitting = false;
            }
        },
        downloadNotaOnly() {
            const canvas = document.createElement('canvas');
            canvas.width = 800;
            canvas.height = 1040;
            const ctx = canvas.getContext('2d');
            const totalFormatted = this.formatRupiah(this.selectedPrice);

            ctx.fillStyle = '#FAF9F6';
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            ctx.fillStyle = '#18181B';
            ctx.font = 'bold 34px monospace';
            ctx.textAlign = 'center';
            ctx.fillText('DEABLACENTERR.ID', canvas.width / 2, 74);

            ctx.font = 'bold 15px sans-serif';
            ctx.fillStyle = '#52525B';
            ctx.fillText('OFFICIAL STREETWEAR & APPAREL', canvas.width / 2, 108);
            ctx.font = '14px sans-serif';
            ctx.fillText('Bekasi, Indonesia', canvas.width / 2, 134);

            ctx.strokeStyle = '#D4D4D8';
            ctx.lineWidth = 2;
            ctx.setLineDash([6, 6]);
            ctx.beginPath();
            ctx.moveTo(60, 165);
            ctx.lineTo(740, 165);
            ctx.stroke();

            ctx.setLineDash([]);
            ctx.font = 'bold 16px monospace';
            ctx.fillStyle = '#18181B';
            ctx.textAlign = 'left';
            ctx.fillText('No. Invoice : ' + this.orderId, 60, 210);
            ctx.textAlign = 'right';
            ctx.fillText(this.orderDate, 740, 210);

            ctx.font = 'bold 15px sans-serif';
            ctx.fillStyle = '#52525B';
            ctx.textAlign = 'left';
            ctx.fillText('PEMESAN  :', 60, 256);
            ctx.fillStyle = '#18181B';
            ctx.fillText(this.name.toUpperCase(), 175, 256);

            ctx.fillStyle = '#52525B';
            ctx.fillText('NO. WA   :', 60, 290);
            ctx.fillStyle = '#18181B';
            ctx.fillText(this.phone, 175, 290);

            ctx.fillStyle = '#52525B';
            ctx.fillText('ALAMAT   :', 60, 324);
            ctx.font = '14px sans-serif';
            ctx.fillStyle = '#18181B';
            const wrappedAddress = this.address.length > 54 ? this.address.substring(0, 51) + '...' : this.address;
            ctx.fillText(wrappedAddress, 175, 324);

            ctx.strokeStyle = '#E4E4E7';
            ctx.beginPath();
            ctx.moveTo(60, 362);
            ctx.lineTo(740, 362);
            ctx.stroke();

            ctx.font = 'bold 14px sans-serif';
            ctx.fillStyle = '#71717A';
            ctx.fillText('ITEM / SIZE', 60, 398);
            ctx.textAlign = 'right';
            ctx.fillText('TOTAL', 740, 398);

            ctx.textAlign = 'left';
            ctx.font = 'bold 16px sans-serif';
            ctx.fillStyle = '#18181B';
            ctx.fillText(this.product, 60, 440);
            ctx.font = '14px sans-serif';
            ctx.fillStyle = '#52525B';
            ctx.fillText('Size: ' + this.size + ' | Qty: 1', 60, 466);

            ctx.textAlign = 'right';
            ctx.font = 'bold 16px monospace';
            ctx.fillStyle = '#18181B';
            ctx.fillText(totalFormatted, 740, 450);

            ctx.strokeStyle = '#D4D4D8';
            ctx.setLineDash([6, 6]);
            ctx.beginPath();
            ctx.moveTo(60, 505);
            ctx.lineTo(740, 505);
            ctx.stroke();

            ctx.setLineDash([]);
            ctx.font = 'bold 15px sans-serif';
            ctx.fillStyle = '#52525B';
            ctx.textAlign = 'left';
            ctx.fillText('SUBTOTAL', 60, 552);
            ctx.textAlign = 'right';
            ctx.fillText(totalFormatted, 740, 552);

            ctx.textAlign = 'left';
            ctx.fillText('ONGKOS KIRIM', 60, 586);
            ctx.textAlign = 'right';
            ctx.fillText('Konfirmasi via WhatsApp', 740, 586);

            ctx.strokeStyle = '#18181B';
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(60, 620);
            ctx.lineTo(740, 620);
            ctx.stroke();

            ctx.font = 'bold 22px sans-serif';
            ctx.fillStyle = '#18181B';
            ctx.textAlign = 'left';
            ctx.fillText('TOTAL TAGIHAN', 60, 666);
            ctx.fillStyle = '#C22A72';
            ctx.textAlign = 'right';
            ctx.fillText(totalFormatted, 740, 666);

            ctx.strokeStyle = '#E4E4E7';
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(60, 718);
            ctx.lineTo(740, 718);
            ctx.stroke();

            ctx.font = 'bold 14px sans-serif';
            ctx.fillStyle = '#52525B';
            ctx.textAlign = 'center';
            ctx.fillText('TERIMA KASIH TELAH BERBELANJA DI DEABLA', canvas.width / 2, 764);
            ctx.font = '12px sans-serif';
            ctx.fillStyle = '#71717A';
            ctx.fillText('Simpan nota ini sebagai bukti pemesanan DEABLACENTERR.ID.', canvas.width / 2, 794);

            const link = document.createElement('a');
            link.download = 'Struk-DEABLA-' + this.orderId + '.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        },
        downloadQris() {
            const imgElement = document.getElementById('qris-image-src');
            if (!imgElement) return;

            const canvas = document.createElement('canvas');
            canvas.width = imgElement.naturalWidth || 1135;
            canvas.height = imgElement.naturalHeight || 1600;
            const ctx = canvas.getContext('2d');
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(imgElement, 0, 0);

            const link = document.createElement('a');
            link.download = 'QRIS-DEABLA.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        }
     }">

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        <!-- HEADER CHECKOUT -->
        <div class="space-y-3 max-w-2xl animate-enter">
            <span class="care-tag">CHECKOUT / DIRECT ORDER</span>
            <h1 class="font-display text-[clamp(2rem,4vw,3rem)] font-medium leading-[1.08] tracking-[-0.025em] text-[var(--text-primary)]">
                Formulir pesanan
            </h1>
            <p class="text-[15px] sm:text-base leading-7 text-[var(--text-secondary)]">
                Isi data penerima dan ukuran hoodie dengan benar. Setelah dikirim, nota pesanan akan tersimpan dan siap dibayar melalui QRIS atau konfirmasi WhatsApp.
            </p>
        </div>

        <!-- SPLIT 2 KOLOM: FORMULIR & LIVE RECEIPT PREVIEW -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

            <!-- KOLOM KIRI: FORMULIR -->
            <div class="lg:col-span-7 apple-surface p-6 sm:p-8">
                <form @submit.prevent="validateAndSubmit()" novalidate class="space-y-5">

                    <div x-show="submitError"
                         x-cloak
                         role="alert"
                         class="rounded-[10px] border border-[var(--negative)] bg-[var(--bg-raised)] p-4 text-sm"
                         style="color: var(--negative);"
                         x-text="submitError"></div>

                    <div>
                        <label for="order-name" class="block text-sm font-medium text-[var(--text-primary)] mb-2">
                            Nama lengkap
                        </label>
                        <input id="order-name"
                               type="text"
                               x-model="name"
                               autocomplete="name"
                               placeholder="Contoh: Raka Pratama"
                               :aria-invalid="Boolean(errors.name).toString()"
                               :class="errors.name ? 'border-[var(--negative)]' : 'border-[var(--border-strong)] focus:border-[var(--accent-ink)]'"
                               class="w-full min-h-[44px] rounded-[10px] border bg-[var(--bg-raised)] px-4 py-2.5 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:outline-none transition-colors duration-150">
                        <p x-show="errors.name" x-cloak role="alert" class="text-xs mt-1.5" style="color: var(--negative);" x-text="errors.name"></p>
                    </div>

                    <div>
                        <label for="order-phone" class="block text-sm font-medium text-[var(--text-primary)] mb-2">
                            Nomor WhatsApp
                        </label>
                        <input id="order-phone"
                               type="tel"
                               x-model="phone"
                               autocomplete="tel"
                               @input="phone = phone.replace(/[^0-9]/g, '')"
                               placeholder="081234567890"
                               maxlength="14"
                               :aria-invalid="Boolean(errors.phone).toString()"
                               :class="errors.phone ? 'border-[var(--negative)]' : 'border-[var(--border-strong)] focus:border-[var(--accent-ink)]'"
                               class="w-full min-h-[44px] rounded-[10px] border bg-[var(--bg-raised)] px-4 py-2.5 font-mono-data text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:outline-none transition-colors duration-150">
                        <p class="text-xs text-[var(--text-muted)] mt-1.5">Awali dengan 08, minimal 10 digit angka.</p>
                        <p x-show="errors.phone" x-cloak role="alert" class="text-xs mt-1" style="color: var(--negative);" x-text="errors.phone"></p>
                    </div>

                    <div>
                        <label for="order-product" class="block text-sm font-medium text-[var(--text-primary)] mb-2">
                            Pilih produk
                        </label>
                        <div class="relative">
                            <select id="order-product"
                                    x-model="product"
                                    :aria-invalid="Boolean(errors.product).toString()"
                                    :class="errors.product ? 'border-[var(--negative)]' : 'border-[var(--border-strong)] focus:border-[var(--accent-ink)]'"
                                    class="w-full min-h-[44px] rounded-[10px] border bg-[var(--bg-raised)] px-4 py-2.5 pr-10 text-sm text-[var(--text-primary)] appearance-none focus:outline-none transition-colors duration-150">
                                <option value="" disabled>Pilih produk terlebih dahulu</option>
                                @foreach($products as $item)
                                    <option value="{{ $item->name }}">
                                        {{ $item->name }} - Rp {{ number_format($item->price, 0, ',', '.') }} ({{ $item->stock > 0 ? 'Stock terbatas' : 'Habis' }})
                                    </option>
                                @endforeach
                            </select>
                            <svg aria-hidden="true"
                                 class="w-4 h-4 text-[var(--text-muted)] absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.5"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6"></path>
                            </svg>
                        </div>
                        <p x-show="errors.product" x-cloak role="alert" class="text-xs mt-1.5" style="color: var(--negative);" x-text="errors.product"></p>
                    </div>

                    <fieldset>
                        <legend class="block text-sm font-medium text-[var(--text-primary)] mb-2">
                            Ukuran hoodie
                        </legend>
                        <div class="grid grid-cols-4 gap-2.5">
                            <template x-for="s in sizes" :key="s">
                                <label :for="'size-' + s" class="block">
                                    <input :id="'size-' + s"
                                           type="radio"
                                           name="size"
                                           :value="s"
                                           x-model="size"
                                           class="sr-only peer">
                                    <span class="apple-press min-h-[44px] rounded-[12px] border border-[var(--border-strong)] bg-[var(--bg-raised)] text-[var(--text-secondary)] flex items-center justify-center font-mono-data text-sm font-medium peer-checked:border-[var(--accent-ink)] peer-checked:bg-[var(--accent-soft)] peer-checked:text-[var(--text-primary)] peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-[var(--accent-ink)] hover:text-[var(--text-primary)]"
                                          x-text="s"></span>
                                </label>
                            </template>
                        </div>
                        <p x-show="errors.size" x-cloak role="alert" class="text-xs mt-1.5" style="color: var(--negative);" x-text="errors.size"></p>
                    </fieldset>

                    <div>
                        <label for="order-address" class="block text-sm font-medium text-[var(--text-primary)] mb-2">
                            Alamat pengiriman lengkap
                        </label>
                        <textarea id="order-address"
                                  x-model="address"
                                  rows="3"
                                  autocomplete="street-address"
                                  placeholder="Nama jalan, nomor rumah, RT/RW, kecamatan, kota, kode pos"
                                  :aria-invalid="Boolean(errors.address).toString()"
                                  :class="errors.address ? 'border-[var(--negative)]' : 'border-[var(--border-strong)] focus:border-[var(--accent-ink)]'"
                                  class="w-full rounded-[10px] border bg-[var(--bg-raised)] px-4 py-3 text-sm text-[var(--text-primary)] placeholder:text-[var(--text-muted)] focus:outline-none transition-colors duration-150 resize-y"></textarea>
                        <p x-show="errors.address" x-cloak role="alert" class="text-xs mt-1.5" style="color: var(--negative);" x-text="errors.address"></p>
                    </div>

                    <button type="submit"
                            :disabled="isSubmitting"
                            class="btn-primary w-full inline-flex items-center justify-center px-5 text-sm font-medium disabled:opacity-60">
                        <span x-show="!isSubmitting">Buat nota dan lanjut bayar</span>
                        <span x-show="isSubmitting" x-cloak>Menyimpan pesanan...</span>
                    </button>

                </form>
            </div>

            <!-- KOLOM KANAN: LIVE THERMAL RECEIPT PREVIEW & INFO TOKO -->
            <aside class="lg:col-span-5 space-y-5 lg:sticky lg:top-24">
                <div class="apple-surface p-5 sm:p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-sm font-medium text-[var(--text-primary)]">Preview nota real-time</h2>
                        <span class="font-mono-data text-xs text-[var(--accent-ink)]"
                              x-text="orderId ? orderId : 'Draft'">Draft</span>
                    </div>

                    <!-- Struk Kertas Thermal -->
                    <div class="bg-[#FAF9F6] text-[#18181B] rounded-[10px] p-5 font-mono-data text-xs border border-black/10 space-y-4">
                        <div class="text-center border-b border-dashed border-[#D4D4D8] pb-3 space-y-1">
                            <p class="text-sm font-medium tracking-tight text-[#18181B]">DEABLACENTERR.ID</p>
                            <p class="text-[11px] text-[#52525B]">Official Streetwear / Bekasi, ID</p>
                        </div>

                        <div class="space-y-1.5 border-b border-[#E4E4E7] pb-3">
                            <div class="flex justify-between gap-3">
                                <span class="text-[#71717A]">Pemesanan</span>
                                <span class="text-right break-words max-w-[60%]" x-text="name.trim() ? name : 'Belum diisi'">Belum diisi</span>
                            </div>
                            <div class="flex justify-between gap-3">
                                <span class="text-[#71717A]">WhatsApp</span>
                                <span class="text-right" x-text="phone.trim() ? phone : 'Belum diisi'">Belum diisi</span>
                            </div>
                            <div class="space-y-0.5 pt-1">
                                <span class="text-[#71717A] block">Alamat kirim</span>
                                <p class="text-[11px] leading-relaxed text-[#3F3F46] break-words"
                                   x-text="address.trim() ? address : 'Belum diisi'"></p>
                            </div>
                        </div>

                        <div class="space-y-2 border-b border-dashed border-[#D4D4D8] pb-3">
                            <div class="flex justify-between gap-3 items-start">
                                <div class="space-y-0.5">
                                    <p class="font-medium text-[#18181B]" x-text="product || 'Belum dipilih'"></p>
                                    <p class="text-[11px] text-[#52525B]">Ukuran <span x-text="size">L</span> / Qty 1</p>
                                </div>
                                <span class="shrink-0 font-medium" x-text="formatRupiah(selectedPrice)">Rp 350.000</span>
                            </div>
                        </div>

                        <div class="flex justify-between items-center text-sm font-medium pt-0.5">
                            <span>Total</span>
                            <span class="text-[#B42368]" x-text="formatRupiah(selectedPrice)">Rp 350.000</span>
                        </div>
                    </div>
                </div>

                <div class="apple-surface p-5 space-y-3">
                    <span class="care-tag">SALURAN RESMI</span>
                    <p class="text-sm leading-6 text-[var(--text-secondary)]">
                        Pesanan diproses dari Bekasi, Indonesia. Butuh bantuan memilih ukuran? Hubungi kami lewat Instagram resmi sebelum melakukan pembayaran.
                    </p>
                    <a href="https://www.instagram.com/deablacenterr.id"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn-secondary w-full inline-flex items-center justify-center px-4 text-sm font-medium">
                        Instagram @deablacenterr.id
                    </a>
                </div>
            </aside>

        </div>
    </div>

    <!-- MODAL NOTA & PEMBAYARAN (Apple Materializing Sheet) -->
    <div x-show="openModal"
         x-cloak
         x-transition:enter="transition duration-200 ease-[cubic-bezier(0.22,1,0.36,1)]"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition duration-160 ease-[cubic-bezier(0.22,1,0.36,1)]"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modal-nota-title"
         @keydown.escape.window="openModal = false"
         @click.self="openModal = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/65 backdrop-blur-md overflow-y-auto">

        <div x-show="openModal"
             x-transition:enter="transition duration-220 ease-[cubic-bezier(0.22,1,0.36,1)]"
             x-transition:enter-start="opacity-0 scale-[0.95] translate-y-2"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition duration-160 ease-[cubic-bezier(0.22,1,0.36,1)]"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-[0.95] translate-y-2"
             class="apple-surface w-full max-w-lg border-[var(--border-strong)] p-5 sm:p-7 space-y-5 my-auto max-h-[92dvh] overflow-y-auto shadow-2xl">

            <div class="flex items-start justify-between gap-4 border-b border-[var(--border-subtle)] pb-4">
                <div class="space-y-1">
                    <span class="care-tag" x-text="'INVOICE / ' + orderId">INVOICE</span>
                    <h2 id="modal-nota-title" class="font-display text-xl font-medium text-[var(--text-primary)] pt-1">
                        Nota pesanan siap dibayar
                    </h2>
                    <p class="text-xs text-[var(--text-secondary)]">
                        Simpan struk belanja lalu selesaikan pembayaran dan kirim konfirmasi ke WhatsApp.
                    </p>
                </div>

                <button type="button"
                        @click="openModal = false"
                        aria-label="Tutup modal nota"
                        class="min-w-[44px] min-h-[44px] rounded-[10px] border border-[var(--border-subtle)] bg-[var(--bg-raised)] hover:bg-[var(--bg-page)] text-[var(--text-primary)] inline-flex items-center justify-center shrink-0 transition-colors duration-150">
                    <svg aria-hidden="true" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                        <path d="M18 6L6 18M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Final Thermal Receipt -->
            <div class="bg-[#FAF9F6] text-[#18181B] rounded-[10px] p-5 font-mono-data text-xs border border-black/10 space-y-3">
                <div class="flex items-center justify-between border-b border-dashed border-[#D4D4D8] pb-2.5">
                    <span class="font-medium" x-text="orderId"></span>
                    <span class="text-[#52525B]" x-text="orderDate"></span>
                </div>

                <div class="space-y-1 border-b border-[#E4E4E7] pb-2.5">
                    <div class="flex justify-between gap-2">
                        <span class="text-[#71717A]">Pemesan</span>
                        <span class="font-medium text-right" x-text="name"></span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-[#71717A]">WhatsApp</span>
                        <span x-text="phone"></span>
                    </div>
                    <div class="pt-1">
                        <span class="text-[#71717A] block">Alamat</span>
                        <p class="text-[11px] text-[#3F3F46] break-words" x-text="address"></p>
                    </div>
                </div>

                <div class="flex justify-between items-start gap-3">
                    <div>
                        <p class="font-medium" x-text="product"></p>
                        <p class="text-[11px] text-[#52525B]">Ukuran <span x-text="size"></span> | Qty 1</p>
                    </div>
                    <span class="font-medium shrink-0" x-text="formatRupiah(selectedPrice)"></span>
                </div>

                <div class="flex justify-between items-center border-t border-dashed border-[#D4D4D8] pt-2.5 text-sm font-medium">
                    <span>Total tagihan</span>
                    <span class="text-[#B42368]" x-text="formatRupiah(selectedPrice)"></span>
                </div>
            </div>

            <button type="button"
                    @click="downloadNotaOnly()"
                    class="btn-secondary w-full inline-flex items-center justify-center gap-2 px-4 text-sm font-medium">
                <svg aria-hidden="true" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"></path>
                </svg>
                <span>Download struk belanja (PNG)</span>
            </button>

            <!-- Metode Pembayaran -->
            <div class="space-y-4">
                <div class="apple-segmented grid grid-cols-2 gap-1"
                     role="tablist"
                     aria-label="Metode pembayaran">
                    <button type="button"
                            role="tab"
                            :aria-selected="(paymentMethod === 'qris').toString()"
                            @click="paymentMethod = 'qris'"
                            :class="paymentMethod === 'qris' ? 'apple-segment-active' : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)]'"
                            class="apple-press min-h-[44px] rounded-[8px] text-sm font-medium">
                        QRIS
                    </button>
                    <button type="button"
                            role="tab"
                            :aria-selected="(paymentMethod === 'bca').toString()"
                            @click="paymentMethod = 'bca'"
                            :class="paymentMethod === 'bca' ? 'apple-segment-active' : 'text-[var(--text-secondary)] hover:text-[var(--text-primary)]'"
                            class="apple-press min-h-[44px] rounded-[8px] text-sm font-medium">
                        Transfer BCA
                    </button>
                </div>

                <!-- QRIS Panel -->
                <div x-show="paymentMethod === 'qris'" class="space-y-3 flex flex-col items-center">
                    <div class="w-56 sm:w-64 aspect-[1135/1600] bg-white p-3 rounded-[12px] border border-[var(--border-subtle)]">
                        <img id="qris-image-src"
                             src="{{ asset('images/qris-deabla.png') }}"
                             alt="Kode QRIS resmi DEABLACENTERR.ID"
                             width="1135"
                             height="1600"
                             class="w-full h-full object-contain">
                    </div>
                    <p class="text-xs text-center text-[var(--text-secondary)]">
                        Scan menggunakan aplikasi m-banking atau dompet digital yang mendukung QRIS.
                    </p>
                    <button type="button"
                            @click="downloadQris()"
                            class="btn-secondary w-full inline-flex items-center justify-center gap-2 px-4 text-sm font-medium">
                        <svg aria-hidden="true" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"></path>
                        </svg>
                        <span>Download gambar QRIS</span>
                    </button>
                </div>

                <!-- Transfer BCA Panel (Placeholder Jujur) -->
                <div x-show="paymentMethod === 'bca'"
                     x-cloak
                     class="rounded-[12px] border border-[var(--border-strong)] bg-[var(--bg-raised)] p-4 space-y-2.5 text-sm">
                    <div class="flex items-center justify-between border-b border-[var(--border-subtle)] pb-2">
                        <span class="text-xs text-[var(--text-muted)]">Bank Central Asia (BCA)</span>
                        <span class="care-tag">Placeholder sementara</span>
                    </div>
                    <div>
                        <p class="text-xs text-[var(--text-muted)]">Nomor Rekening</p>
                        <p class="font-mono-data text-base font-medium text-[var(--text-primary)] mt-0.5">
                            [NO. REKENING BCA MENYUSUL]
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-[var(--text-muted)]">Atas Nama</p>
                        <p class="text-sm font-medium text-[var(--text-primary)] mt-0.5">DEABLA OFFICIAL</p>
                    </div>
                    <p class="text-xs leading-5 text-[var(--text-secondary)] pt-1">
                        Gunakan QRIS untuk pembayaran langsung, atau konfirmasi nomor rekening BCA aktif melalui tombol WhatsApp di bawah.
                    </p>
                </div>
            </div>

            <!-- Tombol WhatsApp -->
            <a :href="'https://wa.me/6283815508515?text=' + encodeURIComponent(
'KONFIRMASI PESANAN & PEMBAYARAN\n\n' +
'No. Invoice: ' + orderId + '\n' +
'Tanggal: ' + orderDate + '\n' +
'Nama Pemesan: ' + name + '\n' +
'No. HP/WA: ' + phone + '\n' +
'Alamat Pengiriman: ' + address + '\n' +
'Metode Pembayaran: ' + (paymentMethod === 'qris' ? 'QRIS' : 'Transfer BCA') + '\n\n' +
'Rincian Produk:\n' +
'1. ' + product + ' (Size: ' + size + ') - 1x @' + formatRupiah(selectedPrice) + '\n\n' +
'Total Pembelian: ' + formatRupiah(selectedPrice))"
               target="_blank"
               rel="noopener noreferrer"
               style="background-color: var(--positive);"
               class="min-h-[44px] w-full rounded-[10px] text-white font-medium text-sm inline-flex items-center justify-center px-5 hover:opacity-90 transition-opacity duration-150">
                Kirim konfirmasi ke WhatsApp
            </a>

        </div>
    </div>

</div>
@endsection
