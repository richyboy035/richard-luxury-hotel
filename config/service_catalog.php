<?php

function hotel_service_slug(string $value): string {
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
    return trim($value, '-');
}

function hotel_service_catalog(): array {
    return [
        'airport-pickup' => [
            'name' => 'Airport Pickup',
            'hero_image' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=1800',
            'card_image' => 'https://images.unsplash.com/photo-1556122071-e404eaedb77f?w=1200',
            'intro' => 'A seamless arrival service designed for guests who want to move through Lagos with comfort and confidence.',
            'description' => 'Our team coordinates your airport transfer from arrival to drop-off with route planning, timing support and vehicle preferences handled before you land.',
            'includes' => [
                'Arrival monitoring and coordinated pickup support',
                'Professional chauffeur transfer to Richard Luxury Hotel',
                'Luggage handling support on pickup and drop-off',
                'Optional return transfer coordination',
            ],
            'benefits' => [
                'Reduces arrival stress after long-haul travel',
                'Improves schedule certainty for business itineraries',
                'Supports families and group travel with custom vehicle planning',
            ],
            'options' => [
                'Sedan transfer',
                'SUV transfer',
                'Executive van transfer',
            ],
            'important_information' => [
                'Final routing and estimated transfer time depend on live Lagos traffic conditions.',
                'Flight details help our team adapt timing when schedules shift.',
                'Pricing is confirmed by the reservations team based on route and vehicle selection.',
            ],
        ],
        'in-room-dining' => [
            'name' => 'In-room Dining',
            'hero_image' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=1800',
            'card_image' => 'https://images.unsplash.com/photo-1559339352-11d035aa65de?w=1200',
            'intro' => 'Curated dining delivered to your room with thoughtful timing, presentation and service.',
            'description' => 'From quiet breakfasts to celebratory evening meals, our culinary team prepares tailored dining experiences that match your schedule and preferences.',
            'includes' => [
                'Scheduled in-room meal delivery',
                'Chef-prepared menu selections',
                'Dining setup and service coordination',
                'Dietary and allergy accommodation support',
            ],
            'benefits' => [
                'Enjoy privacy without sacrificing restaurant-quality service',
                'Ideal for late arrivals, early departures and focused work sessions',
                'Supports personalized meal planning during longer stays',
            ],
            'options' => [
                'Breakfast service',
                'Lunch service',
                'Dinner service',
                'Dessert and beverage pairing',
            ],
            'important_information' => [
                'Menu confirmation is coordinated after your request is received.',
                'Dietary requirements should be submitted with your request details.',
                'Final pricing depends on selected menu and service timing.',
            ],
        ],
        'laundry-concierge' => [
            'name' => 'Laundry & Concierge',
            'hero_image' => 'https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=1800',
            'card_image' => 'https://images.unsplash.com/photo-1516594798947-e65505dbb29d?w=1200',
            'intro' => 'Practical support services that keep your stay organised, polished and effortless.',
            'description' => 'Coordinate laundry handling and concierge assistance through one request so your daily schedule stays smooth from check-in to departure.',
            'includes' => [
                'Laundry collection and return scheduling',
                'Concierge assistance for local arrangements',
                'Time-specific pickup and delivery preferences',
                'Tailored handling notes for garment care and special requests',
            ],
            'benefits' => [
                'Saves time during business-heavy itineraries',
                'Improves comfort on extended and family stays',
                'Offers one channel for practical support needs',
            ],
            'options' => [
                'Laundry service only',
                'Concierge assistance only',
                'Combined laundry and concierge support',
            ],
            'important_information' => [
                'Turnaround time varies by service volume and request complexity.',
                'Concierge requests are handled subject to partner/vendor availability.',
                'Final pricing is confirmed based on selected services and scope.',
            ],
        ],
    ];
}

function hotel_service_slug_from_name(?string $name, array $catalog): ?string {
    if (!$name) {
        return null;
    }

    foreach ($catalog as $slug => $details) {
        if (strcasecmp((string)$details['name'], $name) === 0) {
            return $slug;
        }
    }

    $candidate = hotel_service_slug($name);
    return array_key_exists($candidate, $catalog) ? $candidate : null;
}

function hotel_service_price_label(array $service): string {
    $price = (float)($service['price'] ?? 0);
    $type = (string)($service['pricing_type'] ?? 'on_request');
    if ($type === 'fixed' && $price > 0) {
        return money($price) . ' fixed';
    }
    if ($type === 'hourly' && $price > 0) {
        return money($price) . ' / hour';
    }
    if ($type === 'per_person' && $price > 0) {
        return money($price) . ' / person';
    }
    return 'On request';
}
