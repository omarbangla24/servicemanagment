<?php

return [
    // All configurable menus available to staff.
    // To add a new menu later, just append a new item here.
    'menus' => [
        [
            'key' => 'services',
            'label' => 'Services',
            'route' => 'indexService',
            'request_pattern' => 'services*',
        ],
        [
            'key' => 'reservation_data',
            'label' => 'Reservation Data',
            'route' => 'indexReservationStaff',
            'request_pattern' => 'reservationlist*',
        ],
    ],
];
