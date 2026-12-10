<?php

return [
    'main' => [
        [
            'label' => 'Inicio',
            'icon' => 'heroicon-s-home',
            'route' => 'panel.inicio',
        ],
        [
            'label' => 'Calendario',
            'icon' => 'heroicon-s-calendar',
            'route' => 'panel.calendario',
        ],
    ],

    'sections' => [
        [
            'label' => 'Pagos',
            'items' => [
                // [
                //     'label' => 'Lectores',
                //     'icon' => 'heroicon-s-device-tablet',
                //     'route' => 'panel_pos',
                //     'nuevo' => true,
                //     'available_from' => '2026-08-20',
                //     'show_countdown' => false,
                // ],
                [
                    'label' => 'Enlaces de pago',
                    'icon' => 'heroicon-s-credit-card',
                    'route' => 'panel.enlaces',
                ],
            ],
        ],
    ],
];
