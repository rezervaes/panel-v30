<?php

return [
    'main' => [
        [
            'label' => 'Inicio',
            'icon' => 'heroicon-s-home',
            'route' => 'panel.inicio',
        ],
        [
            'label' => 'Negocios',
            'icon' => 'heroicon-s-briefcase',
            'route' => 'panel.negocios',
        ],
        [
            'label' => 'Calendario',
            'icon' => 'heroicon-s-calendar',
            'route' => 'panel.calendario',
        ],
    ],

    'sections' => [
        [
            'label' => 'Módulos',
            'items' => [
                [
                    'label' => 'Eventos',
                    'icon' => 'heroicon-s-megaphone',
                    'route' => 'panel.eventos',
                ],
                [
                    'label' => 'Servicios',
                    'icon' => 'heroicon-s-bolt',
                    'route' => 'panel.servicios',
                ],

                [
                    'label' => 'Inscripciones',
                    'icon' => 'heroicon-s-clipboard-document-list',
                    'route' => 'panel.inscripciones',
                ],
                [
                    'label' => 'Suscripciones',
                    'icon' => 'heroicon-s-receipt-refund',
                    'route' => 'panel.suscripciones',
                ],
                [
                    'label' => 'Pagos',
                    'icon' => 'heroicon-s-link',
                    'route' => 'panel.pagos',
                ],
                [
                    'label' => 'Cartas',
                    'icon' => 'heroicon-s-bookmark',
                    'route' => 'panel.cartas',
                ],
                [
                    'label' => 'Pedidos',
                    'icon' => 'heroicon-s-bell-alert',
                    'route' => 'panel.pedidos',
                ],
            ],
        ],
        [
            'label' => 'Estadísticas',
            'items' => [
                [
                    'label' => 'Liquidaciones',
                    'icon' => 'heroicon-s-home',
                    'route' => 'panel.liquidaciones',
                ],
            ],
        ],
    ],
];
