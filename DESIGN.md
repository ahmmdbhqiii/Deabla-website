# Design System: DEABLACENTERR.ID (DEABLA)

Dial: ENERGY 2 / RHYTHM 3 / MOTION 2

## 0. Unslop Direction
- **Product:** Toko streetwear resmi DEABLA (DEABLACENTERR.ID, Bekasi) untuk zip hoodie boxy heavyweight 310 GSM ("Love Bombing"), lookbook editorial, jurnal material, dan checkout nota PNG serta QRIS/BCA dan WhatsApp.
- **Character:** Mentah (raw), berat (heavyweight), editorial, tajam.
- **World:** Parkiran beton bertingkat, tangga semen kota, cotton fleece hitam 310 GSM yang kaku, dan sablon pink tajam khas grafik hoodie Love Bombing.
- **Moments:** (1) Hero 3D Coverflow ikonik dengan 3 foto lookbook DEABLA (`hero-banner.webp`, `Love Bombing.webp`, `blog-banner.webp`) bersisi kiri-kanan blur, autoplay 3,6 detik dengan kontrol Jeda/Putar, hover pause, serta Editorial Spec & CTA Strip di bawahnya; (2) Product Inspection Sheet di Home beserta Live Thermal Receipt preview 2-kolom di halaman `/contact`.
- **Signature:** Label teknis garmen ala woven care-tag (`DROP 01 / 310 GSM / DBL-LB01`) dengan hairline border 1px yang konsisten di katalog, jurnal, dan struk belanja.

---

## 1. Visual Theme & Atmosphere
Atmosfer antarmuka dirancang seperti lookbook streetwear independen di atas beton mentah: terstruktur, tegas, dan berjarak lega (Density 5, Variance 7, Motion 5). Mode gelap Charcoal menjadi default untuk membingkai kain fleece hitam dan foto lookbook urban tanpa silau, disertai Mode Terang Concrete Paper yang berfungsi penuh di seluruh header, halaman, modal, dan footer.

---

## 2. Color Palette & Roles

### Dark Mode (Default: Charcoal Concrete)
- **Deep Concrete** (`#0D0D0F`): Footer dan permukaan terdalam.
- **Charcoal Base** (`#111113`): Latar utama halaman (tanpa `#000000` murni).
- **Surface Slate** (`#18181B`): Panel katalog, kartu formulir, dan kontainer modal.
- **Raised Steel** (`#222226`): Input, tombol sekunder, tab tidak aktif, dan care-tag.
- **Hairline Border** (`rgba(244, 244, 245, 0.10)` / strong `0.18`): Pembatas struktural 1px.
- **Chalk Primary** (`#F4F4F5`): Teks judul dan isi utama.
- **Ash Secondary** (`#A8A8B2`): Teks deskripsi dan label navigasi.
- **Muted Zinc** (`#868692`): Teks metadata, caption, dan angka indeks.

### Light Mode (Concrete Paper)
- **Deep Paper** (`#ECEAE4`): Footer dan area sekunder terdalam.
- **Concrete Paper** (`#F6F5F2`): Latar utama halaman yang hangat seperti kertas lookbook.
- **Clean White** (`#FFFFFF`): Panel katalog, kartu formulir, dan kontainer modal.
- **Raised Stone** (`#EFEDE8`): Input, tombol sekunder, tab tidak aktif, dan care-tag.
- **Hairline Border** (`rgba(24, 24, 27, 0.10)` / strong `0.20`): Pembatas struktural 1px.
- **Charcoal Ink** (`#18181B`): Teks judul dan isi utama.
- **Muted Slate** (`#52525B`): Teks deskripsi dan label navigasi.
- **Soft Iron** (`#666670`): Teks metadata dan caption (rasio kontras terjaga >= 4.5:1).

### Single Accent & Semantic Colors
- **Love-Bomb Pink Solid** (`#C22A72`, hover `#A92161`): Satu-satunya warna aksen untuk tombol aksi primer dan status aktif, dipasangkan dengan teks `#FFFFFF` (kontras >= 5.1:1).
- **Love-Bomb Pink Ink** (`#EA6DA7` di Dark Mode, `#B42368` di Light Mode): Aksen teks dan outline fokus keyboard.
- **Semantic Positive** (`#34B37E` dark / `#15803D` light): Indikator stok tersedia dan tombol konfirmasi WhatsApp.
- **Semantic Negative** (`#EF5350` dark / `#C62828` light): Indikator stok habis dan pesan validasi error.

---

## 3. Typography Rules
- **Display / Judul:** `Space Grotesk` (bobot 500 dan 600), sentence case, tracking `-0.025em` pada ukuran besar, tinggi baris `1.05` sampai `1.15`.
- **Body / UI:** `Instrument Sans` (bobot 400 dan 500), panjang baris maksimal 60-65 karakter (`max-w-[60ch]`), tinggi baris santai `1.6`.
- **Mono / Data:** `JetBrains Mono` (bobot 400 dan 500) dengan `font-variant-numeric: tabular-nums` khusus untuk harga Rupiah, gramasi (`310 GSM`), ukuran sentimeter (`58 cm`), kode invoice, dan label care-tag.
- **Aturan Ketat:** Dilarang menggunakan `Inter`, bobot `800-900`, huruf kapital penuh dengan tracking ekstrem pada label kecil, penekanan miring (`italic`), dan karakter em dash.

---

## 4. Component Stylings
- **Buttons:** Tinggi minimum `44px` (`min-h-[44px]`), radius `10px`, tanpa shadow neon dan tanpa gradasi warna. Tombol primer memakai isi solid `#C22A72`, tombol sekunder memakai latar `var(--bg-raised)` dengan border 1px. Efek tekan menggunakan `transform: scale(0.98)`.
- **Panels & Cards:** Radius luar `16px`, radius media internal `12px`, radius kontrol `10px`, radius care-tag `6px` (mengikuti aturan nested radius). Kedalaman pada mode gelap memakai perbedaan langkah permukaan dan hairline border 1px.
- **Inputs & Forms:** Label eksplisit di atas input (`<label for="...">`), tinggi minimum `44px`, radius `10px`, border fokus jelas, helper text di bawah jika perlu, dan pesan error inline (`role="alert"`).
- **Empty, Loading, & Error States:** Preview struk menampilkan label `Belum diisi` secara jujur saat input kosong; tombol submit menampilkan status memuat `Menyimpan pesanan...` saat mengirim data; kegagalan server menampilkan banner error inline dengan instruksi coba ulang tanpa membuka modal palsu.

---

## 5. Layout Principles
- Skala spasi kelipatan `4px` (`4, 8, 12, 16, 24, 32, 48, 64, 96`).
- Arsitektur CSS Grid dengan batas lebar `max-w-7xl` untuk halaman utama dan `max-w-6xl` untuk jurnal dan checkout.
- Hero memakai panggung 3D Coverflow 3-foto di atas diikuti Editorial Spec & CTA Strip 12 kolom di bawahnya.
- Ritme antarbagian dibuat bervariasi: Hero split asimetris -> Product Inspection Sheet 2 kolom -> Ledger komitmen horizontal bernomor `01-03`.
- Di bawah `768px`, semua grid multi-kolom runtuh menjadi 1 kolom tanpa overflow horizontal.

---

## 6. Motion & Interaction
- Satu kurva easing untuk seluruh UI: `cubic-bezier(0.22, 1, 0.36, 1)`.
- Durasi hover/press `120-180ms`, menu/modal `160-220ms`, animasi masuk utama `380ms` hanya melalui `transform` dan `opacity`.
- Tidak ada `animate-pulse`, tidak ada `transition-all`; autoplay carousel 3,6 detik pada hero selalu menghormati tombol Jeda/Putar, pause saat hover, dan `@media (prefers-reduced-motion: reduce)`.
- Menghormati `@media (prefers-reduced-motion: reduce)` secara penuh.

---

## 7. Anti-Patterns (Banned) & R-31 Rationales
- **Dilarang:** `#000000` murni, gradasi pink-ungu, blur glow di latar belakang, emoji dekoratif, angka suka/testimoni/rekening fiktif, 3 kartu fitur identik, double sticky header, pill navigation melayang yang memutus kontras, dan em dash.
- **R-31 Alasan Keputusan Utama:**
  - **Warna:** Charcoal `#111113` dan Concrete Paper `#F6F5F2` mencerminkan tekstur beton lookbook agar hoodie hitam 310 GSM dan aksen pink Love Bombing terbaca tajam tanpa noise visual.
  - **Layout:** Komposisi asimetris dan ledger komitmen memisahkan katalog produk, cerita bahan, dan preview struk langsung agar setiap halaman punya peran jelas.
  - **Tipografi:** `Space Grotesk` memberi suara streetwear tegas, `Instrument Sans` menjaga keterbacaan paragraf panjang, dan `JetBrains Mono` merapikan angka harga serta ukuran sentimeter.
  - **Spasi:** Kelipatan 4px menjaga kesejajaran antar baris spesifikasi, tombol ukuran, dan kolom struk belanja.
  - **Panel & Kartu:** Permukaan bertingkat dengan border 1px menggantikan shadow berlebih dan kartu identik sehingga hierarki muncul dari struktur data.
  - **Ikon:** Ikon garis inline 16px (`stroke-width: 1.5`) hanya dipakai untuk kontrol yang membutuhkan isyarat visual (tema, menu, wishlist, unduh, tutup modal).
