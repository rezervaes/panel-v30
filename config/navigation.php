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
                    'label' => 'Servicios',
                    'icon' => 'heroicon-s-square-2-stack',
                    'route' => 'modulo.servicios',
                ],
                [
                    'label' => 'Inscripciones',
                    'icon' => 'heroicon-s-x-mark',
                    'route' => 'modulo.inscripciones',
                ],
                [
                    'label' => 'Suscripciones',
                    'icon' => 'heroicon-s-x-mark',
                    'route' => 'modulo.suscripciones',
                ],
                [
                    'label' => 'Eventos',
                    'icon' => 'heroicon-s-megaphone',
                    'route' => 'modulo.eventos',
                ],
                [
                    'label' => 'Enlaces de pago',
                    'icon' => 'heroicon-s-credit-card',
                    'route' => 'modulo.pagos',
                ],
                [
                    'label' => 'Pedidos',
                    'icon' => 'heroicon-s-x-mark',
                    'route' => 'modulo.pedidos',
                ],
            ],
        ],
    ],
];
