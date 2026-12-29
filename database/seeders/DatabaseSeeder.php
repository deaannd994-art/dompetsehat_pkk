<?php

namespace Database\Seeders;

use App\Models\DailyTip;
use App\Models\FinancialCheck;
use App\Models\OjkEntity;
use App\Models\PkkAnnouncement;
use App\Models\PkkGroup;
use App\Models\SavingDeposit;
use App\Models\SavingWeek;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. 4 Kelompok PKK (Desa Panongan, Kab. Cirebon)
        $groupsData = [
            [
                'name' => 'PKK Melati RT 04',
                'slug' => 'pkk-melati-rt-04',
                'target_amount' => 12000000,
                // seed_amount 8.000.000 + total setoran Bu Siti 450.000 = 8.450.000 (70%)
                'seed_amount' => 8000000,
                'seed_active_members' => 23,
            ],
            [
                'name' => 'PKK Mawar RT 02',
                'slug' => 'pkk-mawar-rt-02',
                'target_amount' => 10000000,
                'seed_amount' => 6400000,
                'seed_active_members' => 19,
            ],
            [
                'name' => 'Arisan Dasa Wisma Anggrek',
                'slug' => 'arisan-dasa-wisma-anggrek',
                'target_amount' => 9000000,
                'seed_amount' => 5220000,
                'seed_active_members' => 16,
            ],
            [
                'name' => 'PKK Kenanga RT 05',
                'slug' => 'pkk-kenanga-rt-05',
                'target_amount' => 8000000,
                'seed_amount' => 3920000,
                'seed_active_members' => 14,
            ],
        ];

        $groups = [];
        foreach ($groupsData as $data) {
            $groups[$data['slug']] = PkkGroup::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['is_active' => true])
            );
        }

        $melati = $groups['pkk-melati-rt-04'];

        // 2. Demo Member: Bu Siti (WA 0812-3456-7890, PIN 1234)
        $buSiti = User::updateOrCreate(
            ['phone' => '6281234567890'],
            [
                'pkk_group_id' => $melati->id,
                'name' => 'Bu Siti',
                'phone_display' => '0812-3456-7890',
                'pin' => Hash::make('1234'),
                'role' => 'member',
                'weekly_target' => 100000,
                'agreed_at' => now()->subWeeks(4),
            ]
        );

        // 3. Demo Admin: Pengurus PKK (WA 0811-2233-4455, PIN 2026)
        User::updateOrCreate(
            ['phone' => '6281122334455'],
            [
                'pkk_group_id' => $melati->id,
                'name' => 'Pengurus PKK',
                'phone_display' => '0811-2233-4455',
                'pin' => Hash::make('2026'),
                'role' => 'admin',
                'weekly_target' => 100000,
                'agreed_at' => now()->subWeeks(4),
            ]
        );

        // 4. Initial Financial Check for Bu Siti (4.5jt, 2.7jt, 900rb => score 82, Sehat)
        FinancialCheck::firstOrCreate(
            [
                'user_id' => $buSiti->id,
                'income' => 4500000,
                'needs' => 2700000,
                'debt' => 900000,
            ],
            [
                'remain' => 900000,
                'needs_pct' => 60,
                'debt_pct' => 20,
                'remain_pct' => 20,
                'score' => 82,
                'status' => 'sehat',
            ]
        );

        // 5. Saving Weeks & Deposits for Bu Siti (idempotent: total = 450.000)
        // Minggu 1-4: Rp100.000 each (completed -> 4 weeks * 50 = 200 stars)
        // Minggu 5: Rp50.000 (in progress -> 50% of 100.000)
        for ($week = 1; $week <= 4; $week++) {
            SavingWeek::updateOrCreate(
                ['user_id' => $buSiti->id, 'week_number' => $week],
                [
                    'is_completed' => true,
                    'completed_at' => now()->subWeeks(5 - $week),
                ]
            );

            SavingDeposit::firstOrCreate(
                [
                    'user_id' => $buSiti->id,
                    'week_number' => $week,
                    'note' => "Setoran awal demo minggu {$week}",
                ],
                [
                    'pkk_group_id' => $melati->id,
                    'amount' => 100000,
                    'deposited_at' => now()->subWeeks(5 - $week)->toDateString(),
                ]
            );
        }

        SavingWeek::updateOrCreate(
            ['user_id' => $buSiti->id, 'week_number' => 5],
            [
                'is_completed' => false,
                'completed_at' => null,
            ]
        );

        SavingDeposit::firstOrCreate(
            [
                'user_id' => $buSiti->id,
                'week_number' => 5,
                'note' => 'Setoran awal demo minggu 5',
            ],
            [
                'pkk_group_id' => $melati->id,
                'amount' => 50000,
                'deposited_at' => now()->toDateString(),
            ]
        );

        // 6. 4 Tips Harian Anti-Pinjol (exact match from DAILY_TIPS in app_2.js)
        $tips = [
            [
                'sort_order' => 1,
                'tag' => '🛡️ Tips 1 dari 4 • Anti Jebakan',
                'title' => 'Pinjol Legal Tidak Boleh Akses Kontak & Galeri HP',
                'body' => 'Kalau ada aplikasi pinjaman minta izin lihat daftar kontak WhatsApp atau foto di HP, langsung hapus saja ya, Bu! Itu ciri kuat pinjol ilegal.',
            ],
            [
                'sort_order' => 2,
                'tag' => '📏 Tips 2 dari 4 • Aturan Emas 30%',
                'title' => 'Jaga Total Cicilan Maksimal 30% dari Pemasukan',
                'body' => 'Misalnya pemasukan keluarga Rp4,5 juta, usahakan semua cicilan dijumlahkan tidak lebih dari Rp1,35 juta agar dapur tetap ngebul dengan tenang.',
            ],
            [
                'sort_order' => 3,
                'tag' => '⚠️ Tips 3 dari 4 • Waspada Bunga Harian',
                'title' => 'Bunga 1% Sehari Terdengar Kecil, Sebulan Jadi 30%!',
                'body' => 'Pinjol ilegal sering menyamarkan bunga per hari supaya terlihat ringan. Pinjam Rp3 juta selama 3 bulan bisa harus balik hampir Rp6 juta.',
            ],
            [
                'sort_order' => 4,
                'tag' => '🌸 Tips 4 dari 4 • Kekuatan Ibu-Ibu PKK',
                'title' => 'Dana Darurat Kecil Lebih Tenang daripada Utang Kilat',
                'body' => 'Menyisihkan Rp25.000–Rp50.000 per minggu bareng kelompok PKK jauh lebih menenangkan saat anak butuh biaya sekolah mendadak.',
            ],
        ];

        foreach ($tips as $tip) {
            DailyTip::updateOrCreate(
                ['sort_order' => $tip['sort_order']],
                array_merge($tip, ['is_active' => true])
            );
        }

        // 7. Pengumuman PKK
        PkkAnnouncement::updateOrCreate(
            [
                'pkk_group_id' => $melati->id,
                'title' => 'Target RT 04 Tembus 70%!',
            ],
            [
                'emoji' => '🌸',
                'body' => 'Alhamdulillah, kekompakan ibu-ibu terus meningkat minggu ini. Sedikit lagi mencapai target Rp12 juta bersama!',
                'tone' => 'primary',
                'event_date' => now()->toDateString(),
                'is_active' => true,
            ]
        );

        PkkAnnouncement::updateOrCreate(
            [
                'pkk_group_id' => null,
                'title' => 'Pertemuan Arisan & Edukasi OJK 157',
            ],
            [
                'emoji' => '📅',
                'body' => 'Hari Minggu pukul 10.00 WIB di Balai Desa — bahas cara cek pinjol ilegal lewat WA resmi OJK 081-157-157-157.',
                'tone' => 'neutral',
                'event_date' => now()->next('Sunday')->toDateString(),
                'is_active' => true,
            ]
        );

        // 8. Contoh referensi OJK Entities (edukasi — selalu konfirmasi ke OJK 157)
        $entities = [
            [
                'name' => 'Koperasi PKK',
                'category' => 'cooperative',
                'status' => 'resmi',
                'description' => 'Contoh koperasi komunitas desa. Pastikan memiliki badan hukum jelas, transparan, dan cicilan tetap di bawah 30% pemasukan.',
                'is_verified_demo' => true,
            ],
            [
                'name' => 'BRI',
                'category' => 'bank',
                'status' => 'resmi',
                'description' => 'Bank Rakyat Indonesia — contoh bank resmi berizin dan diawasi OJK serta dijamin LPS.',
                'is_verified_demo' => true,
            ],
            [
                'name' => 'Bank Mandiri',
                'category' => 'bank',
                'status' => 'resmi',
                'description' => 'Contoh bank umum resmi berizin dan diawasi OJK.',
                'is_verified_demo' => true,
            ],
            [
                'name' => 'BNI',
                'category' => 'bank',
                'status' => 'resmi',
                'description' => 'Bank Negara Indonesia — contoh bank umum resmi berizin dan diawasi OJK.',
                'is_verified_demo' => true,
            ],
            [
                'name' => 'Pegadaian',
                'category' => 'bank',
                'status' => 'resmi',
                'description' => 'Contoh lembaga pembiayaan gadai resmi yang diawasi OJK.',
                'is_verified_demo' => true,
            ],
            [
                'name' => 'Dana Kilat WA',
                'category' => 'unverified_warning',
                'status' => 'tidak_terdaftar',
                'description' => 'Contoh simulasi tawaran pinjaman lewat WhatsApp pribadi tanpa izin jelas. Hindari dan jangan berikan foto KTP maupun akses kontak HP.',
                'is_verified_demo' => false,
            ],
        ];

        foreach ($entities as $entity) {
            $normalized = Str::of($entity['name'])->lower()->trim()->replaceMatches('/\s+/', ' ')->toString();
            OjkEntity::updateOrCreate(
                ['normalized_name' => $normalized],
                array_merge($entity, ['normalized_name' => $normalized])
            );
        }
    }
}
