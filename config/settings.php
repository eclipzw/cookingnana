<?php
$site = [
    'name' => 'Cooking Nana',
    'logo' => 'images/6.jpg',
    'menu_pdf' => 'data/menu.pdf',
    'email' => 'cooking.nana.rs@gmail.com',
    'phone_uri' => '+33615391403',
    'phone_display' => '06 15 39 14 03',
    'phones' => [
        ['uri' => '+33615391403', 'display' => '06 15 39 14 03'],
    ],
    'instagram' => 'https://www.instagram.com/cookingnanaaa',
    'locations' => [
        [
            'index' => '01',
            'name' => 'Villiers-sur-Marne',
            'address' => '5 rue des Ecoles 94350',
            'map_url' => 'https://maps.google.com/?q=5+rue+des+Ecoles+94350+Villiers-sur-Marne',
        ],
    ],
];


function h($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
