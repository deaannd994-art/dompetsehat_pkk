<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Prototype / Demo Toolbar
    |--------------------------------------------------------------------------
    | Set SHOW_PROTO_TOOLBAR=false in production when deploying for citizens.
    */
    'show_proto_toolbar' => (bool) env('SHOW_PROTO_TOOLBAR', true),

    /*
    |--------------------------------------------------------------------------
    | Financial Health Thresholds (%)
    |--------------------------------------------------------------------------
    */
    'debt_safe_ratio' => (int) env('DS_DEBT_SAFE_RATIO', 30),
    'debt_danger_ratio' => (int) env('DS_DEBT_DANGER_RATIO', 40),
    'min_saving_ratio' => (int) env('DS_MIN_SAVING_RATIO', 10),

    /*
    |--------------------------------------------------------------------------
    | Loan Simulation Rates (Single Source of Truth — synced to frontend JS)
    |--------------------------------------------------------------------------
    | Catatan: Suku bunga "legal" memakai asumsi edukasi ~0,3%/hari (9%/bln)
    | dengan batas total biaya maksimal 100% pokok. Sesuaikan nilai ini bila
    | terdapat pembaruan regulasi batas maksimum manfaat ekonomi dari OJK.
    */
    'loan_rates' => [
        'koperasi' => [
            'label' => 'Koperasi / Cicilan Aman',
            'badge_text' => 'Cicilan Aman / Koperasi',
            'badge_class' => 'pill-sehat',
            'box_tone' => 'safe',
            'rate_label' => '~1% / bulan',
            'admin_flat' => 25000,
            'admin_rate' => 0.0,
            'monthly_rate' => 0.01,
            'cap_total_cost' => false,
        ],
        'legal' => [
            'label' => 'Pinjol Legal (OJK)',
            'badge_text' => 'Pinjol Legal (OJK)',
            'badge_class' => 'pill-waspada',
            'box_tone' => 'warn',
            'rate_label' => '0,3% / hari',
            'admin_flat' => 0,
            'admin_rate' => 0.05,
            'monthly_rate' => 0.09,
            'cap_total_cost' => true,
        ],
        'ilegal' => [
            'label' => 'Pinjol Ilegal / Harian',
            'badge_text' => 'Pinjol Ilegal / Harian',
            'badge_class' => 'pill-bahaya',
            'box_tone' => 'danger',
            'rate_label' => '1% / hari + Potong',
            'admin_flat' => 0,
            'admin_rate' => 0.20,
            'monthly_rate' => 0.30,
            'cap_total_cost' => false,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Relatable Household Impact Conversions
    |--------------------------------------------------------------------------
    */
    'impact' => [
        'rice_price_per_kg' => (int) env('DS_RICE_PRICE_PER_KG', 15000),
        'school_allowance_per_month' => (int) env('DS_SCHOOL_ALLOWANCE_PER_MONTH', 450000),
        'school_allowance_per_day' => (int) env('DS_SCHOOL_ALLOWANCE_PER_DAY', 15000),
    ],

    /*
    |--------------------------------------------------------------------------
    | Savings Challenge & Gamification Defaults
    |--------------------------------------------------------------------------
    */
    'savings' => [
        'default_weekly_target' => (int) env('DS_WEEKLY_TARGET', 100000),
        'total_weeks' => 12,
        'stars_per_week' => 50,
        'weekly_target_bonus_stars' => 25,
        'min_deposit' => 1000,
        'max_deposit' => 50000000,
        'ratu_celengan_threshold' => 50000,
        'konsisten_weeks_threshold' => 4,
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Financial Health & Simulation Seed Values (for guests/new users)
    |--------------------------------------------------------------------------
    */
    'defaults' => [
        'income' => 4500000,
        'needs' => 2700000,
        'debt' => 900000,
        'sim_amount' => 3000000,
        'sim_months' => 3,
        'sim_type' => 'ilegal',
    ],

    /*
    |--------------------------------------------------------------------------
    | Official OJK Contact Channels
    |--------------------------------------------------------------------------
    */
    'ojk' => [
        'phone' => '157',
        'whatsapp' => '081-157-157-157',
        'whatsapp_raw' => '6281157157157',
        'email' => 'kontak157@ojk.go.id',
    ],
];
