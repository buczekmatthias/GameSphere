<?php

return [
    'form' => [
        'description' => [
            'min_length' => 50
        ],
        'files' => [
            'avatar' => [
                'accept_type' => 'image/jpeg,image/png',
                'max_size' => 10240, //10MB
            ],
            'thumbnail' => [
                'accept_type' => 'image/jpeg,image/png,image/webp'
            ],
            'media' => [
                'accept_type' => 'image/jpeg,image/png,image/webp,video/mp4',
                'max_files' => 6,
                'max_size' => 10240, //10MB
                'max_size_display' => '10MB'
            ]
        ]
    ]
];
