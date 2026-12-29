# DompetSehat PKK — Smart Budgeting & Simulasi Bebas Pinjol

Aplikasi web edukatif literasi keuangan keluarga berbasis **Laravel 12** dengan antarmuka responsif (*mobile-first* & desktop *app shell*) untuk membantu ibu-ibu rumah tangga serta **Kelompok PKK & Keluarga** mengatur anggaran, memahami risiko bunga pinjaman online ilegal, dan menabung bersama dengan aman.

---

## Fitur Utama

1. **Autentikasi Modern & Mode Tamu (`/masuk`, `/daftar`, `/mode-tamu`)**
   - Layout autentikasi 2 kolom pada desktop (panel informasi & form bersih) dan 1 kolom pada mobile.
   - Masuk dan daftar menggunakan **Nomor WhatsApp** (otomatis dinormalisasi `08xx` / `+628xx` → `628xx`) + **PIN 4 angka** (di-hash bcrypt & dilindungi `RateLimiter` `5 percobaan/menit` per WA + IP).
   - Mode Tamu berjalan penuh tanpa daftar (progres tersimpan di sesi).
2. **Beranda (`/`)**
   - Indikator skor kesehatan keuangan (*semi-donut gauge*), 3 pintasan cepat, progres tabungan minggu aktif + modal *Catat Setoran*, serta carousel tips anti-pinjol dari database.
3. **Cek Keuangan (`/cek-keuangan`)**
   - 3 preset cepat (`Aman 20%`, `Waspada 35%`, `Berat 50%`), 3 slider interaktif (kalkulasi instan `0ms` + simpan debounced `~250ms` ke DB/session), diagram donat SVG, penggaris batas aman cicilan 30%, dan modal *4 Langkah Ringankan Beban*.
4. **Simulasi Pinjol (`/simulasi-pinjol`)**
   - Perbandingan **Koperasi / Cicilan Aman** vs **Pinjol Legal (OJK)** (batas total biaya maks. 100% pokok) vs **Pinjol Ilegal / Harian**.
   - Grafik batang bertumpuk ternormalisasi tepat `100%`, kotak **Uang Menguap**, konversi ke **~kg beras & bulan uang saku anak**, serta modal **Cek Legalitas OJK 157** (`/api/ojk-check`).
5. **Nabung PKK (`/nabung-pkk`)**
   - *Privacy-safe community challenge*: total dana darurat kelompok dihitung deterministik dari `seed_amount + SUM(saving_deposits.amount)` tanpa *double-counting* dan tanpa memamerkan nominal pribadi anggota.
   - Kalender misi 12 minggu, 4 lencana dinamis, serta modal **Bagikan ke WhatsApp PKK** (kirim link WA, salin teks, & **unduh poster PNG `1080×1080`** dengan data dinamis).
6. **Panel Pengurus PKK (`/admin`)**
   - Khusus role `admin`: ringkasan agregat anonim per kelompok + CRUD **Kelompok PKK**, **Tips Harian**, **Pengumuman**, dan **Referensi OJK**.

---

## Akun Demo (Seeder)

| Peran | Nama | Nomor WhatsApp | PIN 4 Angka | Kelompok |
| --- | --- | --- | --- | --- |
| **Member** | Bu Siti | `0812-3456-7890` | `1234` | PKK Melati RT 04 |
| **Admin (Pengurus)** | Pengurus PKK | `0811-2233-4455` | `2026` | PKK Melati RT 04 |

> **Catatan keamanan:** Ganti PIN akun demo sebelum aplikasi digunakan pada lingkungan produksi.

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
- `RoutesAndSecurityTest` (termasuk verifikasi bahwa route prototipe sudah dihapus dan bebas teks lokasi/instansi tertentu)

---

## Disclaimer Data OJK

Daftar referensi lembaga pada fitur `/api/ojk-check` merupakan **simulasi edukasi**. Untuk kepastian legalitas resmi, selalu hubungi kanal resmi OJK:
- Telepon: **157**
- WhatsApp: **081-157-157-157**
- Email: **kontak157@ojk.go.id**
