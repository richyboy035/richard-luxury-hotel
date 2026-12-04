<?php

function hotel_room_fallback_image(): string {
    $svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1600 1000'>"
        . "<defs><linearGradient id='g' x1='0' x2='1' y1='0' y2='1'>"
        . "<stop offset='0' stop-color='#263027'/><stop offset='1' stop-color='#3a2f20'/>"
        . "</linearGradient></defs>"
        . "<rect width='1600' height='1000' fill='url(#g)'/>"
        . "<rect x='90' y='90' width='1420' height='820' fill='none' stroke='#c5a770' stroke-width='3' opacity='.55'/>"
        . "<text x='800' y='520' fill='#e7d4b0' font-family='Playfair Display,serif' font-size='78' text-anchor='middle'>Richard Luxury Hotel</text>"
        . "<text x='800' y='592' fill='#f4ecdf' font-family='DM Sans,sans-serif' font-size='28' letter-spacing='3' text-anchor='middle'>ROOM IMAGE UNAVAILABLE</text>"
        . "</svg>";

    return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
}

function hotel_room_catalog(): array {
    return [
        'deluxe-city-room' => [
            'name' => 'Deluxe City Room',
            'category' => 'Classic Collection',
            'size_sqm' => 38,
            'bed_configuration' => '1 king bed or 2 twin beds',
            'bathrooms' => 1,
            'max_guests' => 2,
            'view' => 'Lagos skyline',
            'hero_image' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=1800',
            'gallery' => [
                'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=1800',
                'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=1800',
                'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=1800',
                'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1800',
            ],
            'amenities' => [
                'Air conditioning',
                'High-speed Wi-Fi',
                'Smart television',
                'Dedicated workspace',
                'Wardrobe',
                'Mini bar',
                'Tea and coffee facilities',
                'In-room safe',
            ],
            'bathroom_details' => [
                '1 marble-finished bathroom',
                'Rain shower with hand shower',
                'Vanity with illuminated mirror',
                'Luxury towels and premium toiletries',
            ],
        ],
        'executive-suite' => [
            'name' => 'Executive Suite',
            'category' => 'Signature Collection',
            'size_sqm' => 62,
            'bed_configuration' => '1 king bed + separate lounge',
            'bathrooms' => 1,
            'max_guests' => 3,
            'view' => 'City and courtyard view',
            'hero_image' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=1800',
            'gallery' => [
                'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=1800',
                'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=1800',
                'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=1800',
                'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=1800',
            ],
            'amenities' => [
                'Air conditioning',
                'High-speed Wi-Fi',
                'Smart television',
                'Executive workspace',
                'Walk-in wardrobe',
                'Mini bar',
                'Tea and coffee facilities',
                'In-room safe',
            ],
            'bathroom_details' => [
                '1 spacious bathroom with premium finishes',
                'Rain shower and deep-soak bathtub',
                'Double vanity',
                'Luxury towels and curated amenities',
            ],
        ],
        'presidential-suite' => [
            'name' => 'Presidential Suite',
            'category' => 'Private Residence Collection',
            'size_sqm' => 118,
            'bed_configuration' => '1 king bed + private living and dining',
            'bathrooms' => 2,
            'max_guests' => 4,
            'view' => 'Panoramic Lagos city view',
            'hero_image' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=1800',
            'gallery' => [
                'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=1800',
                'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1800',
                'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?w=1800',
                'https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=1800',
            ],
            'amenities' => [
                'Air conditioning',
                'High-speed Wi-Fi',
                'Multiple smart televisions',
                'Executive workspace',
                'Private wardrobe room',
                'Curated mini bar',
                'Tea and coffee facilities',
                'In-room safe',
            ],
            'bathroom_details' => [
                '2 luxury bathrooms',
                'Rain shower and freestanding bathtub',
                'Double vanity with dressing mirrors',
                'Premium towels, robes and bathroom amenities',
            ],
        ],
    ];
}

function hotel_room_slug(string $value): string {
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
    return trim($value, '-');
}

function hotel_room_gallery_images(array $room): array {
    $fallback = hotel_room_fallback_image();
    $images = [];
    $candidates = [];

    if (!empty($room['hero_image']) && is_string($room['hero_image'])) {
        $candidates[] = trim($room['hero_image']);
    }

    if (!empty($room['gallery']) && is_array($room['gallery'])) {
        foreach ($room['gallery'] as $image) {
            if (is_string($image)) {
                $candidates[] = trim($image);
            }
        }
    }

    foreach ($candidates as $image) {
        if ($image !== '' && !in_array($image, $images, true)) {
            $images[] = $image;
        }
    }

    if (!$images) {
        $images[] = $fallback;
    }

    return $images;
}

function hotel_room_slug_from_name(?string $name, array $catalog): ?string {
    if (!$name) {
        return null;
    }

    foreach ($catalog as $slug => $details) {
        if (strcasecmp((string)$details['name'], $name) === 0) {
            return $slug;
        }
    }

    $candidate = hotel_room_slug($name);
    return array_key_exists($candidate, $catalog) ? $candidate : null;
}
