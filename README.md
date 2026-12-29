# DompetSehat PKK — Smart Budgeting & Simulasi Bebas Pinjol

Aplikasi web edukatif dan gamifikasi literasi keuangan keluarga berbasis **Laravel 12** yang dirancang ramah *mobile-first* (`390×844 px`) dan responsif desktop untuk membantu ibu-ibu rumah tangga & anggota **Kelompok PKK Desa Panongan, Kabupaten Cirebon** (Universitas Kuningan) mengatur anggaran keluarga, memahami jebakan bunga pinjaman online ilegal, dan menabung bersama dengan aman.

---

## Fitur Utama

1. **Autentikasi Sederhana & Mode Tamu (`/masuk`, `/daftar`, `/mode-tamu`)**
   - Masuk dan daftar menggunakan **Nomor WhatsApp** (otomatis dinormalisasi `08xx` / `+628xx` → `628xx`) + **PIN 4 angka** (di-hash bcrypt & dilindungi `RateLimiter` `5 percobaan/menit` per WA + IP).
   - Mode Tamu langsung berjalan penuh tanpa daftar (progres tersimpan di session).
2. **Beranda Ringkas (`/`)**
   - Skor kesehatan keuangan (*semi-donut gauge*), 3 pintasan cepat, progres tabungan minggu aktif + modal *Catat Setoran*, serta carousel tips anti-pinjol dari database.
3. **Cek Kesehatan Keuangan (`/cek-keuangan`)**
   - 3 preset cepat (`Aman 20%`, `Waspada 35%`, `Berat 50%`), 3 slider interaktif (kalkulasi instan `0ms` + simpan debounced `~250ms` ke DB/session), diagram donat SVG, penggaris batas aman cicilan 30%, dan modal *4 Langkah Ringankan Beban*.
4. **Simulasi Cicilan vs. Jebakan Pinjol (`/simulasi-pinjol`)**
   - Perbandingan **Koperasi / Cicilan Aman** vs **Pinjol Legal (OJK)** (dengan *cap* total biaya maks. 100% pokok) vs **Pinjol Ilegal / Harian**.
   - Grafik batang bertumpuk ternormalisasi tepat `100%`, kotak **Uang Menguap**, konversi ke **~kg beras & bulan uang saku anak**, serta modal **Cek Legalitas OJK 157** (`/api/ojk-check`).
5. **Tantangan Nabung PKK (`/nabung-pkk`)**
   - *Privacy-safe community challenge* (total dana darurat kelompok dihitung deterministik dari `seed_amount + SUM(saving_deposits.amount)` tanpa *double-counting* dan tanpa memamerkan nominal pribadi anggota).
   - Kalender misi 12 minggu, 4 lencana dinamis, serta modal **Bagikan ke WhatsApp PKK** (kirim link WA, salin teks, & **unduh poster PNG `1080×1080`** dengan data dinamis).
6. **Design System Mini (`/design-system`) & Kanvas 7 Frame (`/showcase`)**
   - 8 token warna, tipografi `Plus Jakarta Sans`, tombol `48px`, slider, badge, dan pratinjau *read-only* (`inert`) 7 artboard berdampingan.
7. **Panel Pengurus PKK (`/admin`)**
   - Khusus role `admin`: ringkasan agregat anonim per kelompok + CRUD **Kelompok PKK**, **Tips Harian**, **Pengumuman**, dan **Referensi OJK**.

---

## Akun Demo (Seeder)

| Peran | Nama | Nomor WhatsApp | PIN 4 Angka | Kelompok |
| --- | --- | --- | --- | --- |
| **Member** | Bu Siti | `0812-3456-7890` | `1234` | PKK Melati RT 04 |
| **Admin (Pengurus)** | Pengurus PKK | `0811-2233-4455` | `2026` | PKK Melati RT 04 |

> **Catatan keamanan:** Ganti PIN akun demo sebelum aplikasi digunakan pada lingkungan produksi warga.

---

## Cara Menjalankan di Lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm install
npm run build
php artisan serve
```

Default database menggunakan **SQLite** (`database/database.sqlite`), namun seluruh migration ditulis kompatibel dengan **MySQL/MariaDB**.

### Konfigurasi Opsional (`.env`)

- `SHOW_PROTO_TOOLBAR=true` — tampilkan toolbar `Responsif | HP 390×844 | Kanvas 7 Frame` (ubah ke `false` saat rilis warga).
- `DS_DEBT_SAFE_RATIO=30` — batas aman cicilan (%).
- `DS_RICE_PRICE_PER_KG=15000` — asumsi harga beras untuk konversi dampak bunga.
- `DS_WEEKLY_TARGET=100000` — target tabungan mingguan default.

---

## Pengujian Otomatis

```bash
php artisan test
```

Seluruh pengujian mencakup:
- `FinancialHealthServiceTest`
- `LoanSimulationServiceTest`
- `AuthAndRateLimitTest`
- `SavingsChallengeTest`
- `RoutesAndSecurityTest`

---

## Disclaimer Data OJK

Daftar referensi lembaga pada fitur `/api/ojk-check` merupakan **simulasi edukasi**. Untuk kepastian legalitas resmi, selalu hubungi kanal resmi OJK:
- Telepon: **157**
- WhatsApp: **081-157-157-157**
- Email: **kontak157@ojk.go.id**
