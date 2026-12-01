<?php

/*
|--------------------------------------------------------------------------
| Menu Sidebar
|--------------------------------------------------------------------------
|
| Sistem-user hanya memiliki tiga fitur utama: User, Unit, dan Audit Log.
| Semua menu dapat diakses oleh user yang sudah login.
|
*/

return [
    [
        'title' => 'Menu Utama',
        'menus' => [
            [
                'label' => 'Dashboard',
                'icon' => 'bi-grid-fill',
                'route' => 'dashboard',
                'route_pattern' => 'dashboard',
            ],
            [
                'label' => 'Users',
                'icon' => 'bi-people-fill',
                'route' => 'users.index',
                'route_pattern' => 'users.*',
            ],
            [
                'label' => 'Units',
                'icon' => 'bi-buildings-fill',
                'route' => 'units.index',
                'route_pattern' => 'units.*',
            ],
        ],
    ],
    [
        'title' => 'Laporan',
        'menus' => [
            [
                'label' => 'Audit Log',
                'icon' => 'bi-clock-history',
                'route' => 'activity-logs.index',
                'route_pattern' => 'activity-logs.*',
            ],
        ],
    ],
];
