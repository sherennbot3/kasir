<?php

/*
 * Menu sidebar admin.
 * Item yang route-nya belum dibuat tampil abu-abu (nonaktif) dan otomatis
 * menjadi link aktif begitu route dengan nama tersebut didaftarkan.
 */
return [
    ['name' => 'Dashboard',         'icon' => 'house',        'route' => 'admin.dashboard',        'active' => 'admin.dashboard'],
    ['name' => 'Produk & Stok',     'icon' => 'gift',         'route' => 'admin.products.index',   'active' => 'admin.products.*'],
    ['name' => 'Kategori & Satuan', 'icon' => 'align-left',   'route' => 'admin.categories.index', 'active' => ['admin.categories.*', 'admin.units.*']],
    ['name' => 'Stok Masuk',        'icon' => 'download',     'route' => 'admin.stock-ins.index',  'active' => 'admin.stock-ins.*'],
    ['name' => 'Stok Opname',       'icon' => 'square-pen',   'route' => 'admin.stock-opnames.index', 'active' => 'admin.stock-opnames.*'],
    ['name' => 'Penjualan',         'icon' => 'wallet',       'route' => 'admin.sales.index',      'active' => 'admin.sales.*'],
    ['name' => 'Laporan',           'icon' => 'chart-column', 'route' => 'admin.reports.index',    'active' => 'admin.reports.*'],
    ['name' => 'Pengguna',          'icon' => 'user-round',   'route' => 'admin.users.index',      'active' => 'admin.users.*'],
    ['name' => 'Pengaturan',        'icon' => 'settings',     'route' => 'admin.settings.edit',    'active' => 'admin.settings.*'],
];
