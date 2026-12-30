<?php

return [
    'kode_program_default' => 'PRIK272',

    'nama_program_default' => 'PROGRAM IKATAN TARGET PRODUK KATEGORI 2 (SC, BR20, BR500, CO2, SP8) 2027',

    'produk_target' => [
        'BR20',
        'BR500',
        'SC',
        'SP8',
        'CO2',
    ],

    'produk_labels' => [
        'BR20' => 'BR 20',
        'BR500' => 'BR 500',
        'SC' => 'SC',
        'SP8' => 'SP8',
        'CO2' => 'CO2',
    ],

    'baseline_histori_dari' => '2026-07-01',
    'baseline_histori_sampai' => '2026-12-31',
    'periode_dari' => '2027-01-01',
    'periode_sampai' => '2027-07-31',
    'top_max' => 35,
    'new_outlet_monthly_qty' => 10,

    // Tabel Target Growth berdasarkan History Omset 6 Bulan (Jul - Des 2026) dalam Qty (dus)
    'growth_tiers' => [
        ['min' => 60,   'max' => 120,  'growth_percent' => 20.0, 'label' => '60 - 120'],
        ['min' => 121,  'max' => 180,  'growth_percent' => 18.5, 'label' => '121 - 180'],
        ['min' => 181,  'max' => 240,  'growth_percent' => 17.0, 'label' => '181 - 240'],
        ['min' => 241,  'max' => 300,  'growth_percent' => 15.5, 'label' => '241 - 300'],
        ['min' => 301,  'max' => 360,  'growth_percent' => 14.0, 'label' => '301 - 360'],
        ['min' => 361,  'max' => 420,  'growth_percent' => 12.5, 'label' => '361 - 420'],
        ['min' => 421,  'max' => 480,  'growth_percent' => 11.0, 'label' => '421 - 480'],
        ['min' => 481,  'max' => 540,  'growth_percent' => 9.5,  'label' => '481 - 540'],
        ['min' => 541,  'max' => 600,  'growth_percent' => 8.0,  'label' => '541 - 600'],
        ['min' => 601,  'max' => 750,  'growth_percent' => 7.0,  'label' => '601 - 750'],
        ['min' => 751,  'max' => 900,  'growth_percent' => 6.0,  'label' => '751 - 900'],
        ['min' => 901,  'max' => 1050, 'growth_percent' => 5.0,  'label' => '901 - 1.050'],
        ['min' => 1051, 'max' => 1200, 'growth_percent' => 4.0,  'label' => '1.051 - 1.200'],
        ['min' => 1201, 'max' => null, 'growth_percent' => 3.0,  'label' => '1.201 - UP'],
    ],

    // Reward per dus sesuai Internal Memo 2026/MARK/IM/XII/086
    'reward_per_dus' => [
        'BR20'  => 6500,
        'BR500' => 17000,
        'SC'    => 7000,
        'SP8'   => 3000,
        'CO2'   => 11500,
    ],
];
