<?php
define('BYO_BASE_PRICE', 6.50);

/** Small lookup since category icon art isn't stored in the DB. */
function category_icon(string $slug): string
{
    $icons = [
        'burgers' => 'assets/images/category-01.png',
        'hot-dogs' => 'assets/images/category-02.png',
        'sausage-rolls' => 'assets/images/category-03.png',
        'fries-sides' => 'assets/images/category-04.png',
        'shakes-drinks' => 'assets/images/today-03.png',
    ];
    return $icons[$slug] ?? 'assets/images/category-01.png';
}

function tag_class(?string $tag): string
{
    return match ($tag) {
        'Spicy' => 'spicy',
        'New' => 'new',
        'Veg' => 'veg',
        default => '',
    };
}

function is_photo_image(string $path): bool
{
    $photos = ['special-03.jpg', 'cheeseburger-bacon-fries-lygoqr48.jpg', 'pexels-photo-2983098.png', 'special-02.jpg'];
    foreach ($photos as $p) {
        if (str_contains($path, $p)) {
            return true;
        }
    }
    return false;
}

function star_markup(float $rating): string
{
    $full = (int) round($rating);
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        $html .= $i <= $full ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star"></i>';
    }
    return $html;
}
