<?php
declare(strict_types=1);

namespace App\Model;

/**
 * Provides the Punjabi Gharana product catalog, hero slides, gallery tiles, and store locations.
 */
class CatalogRepository
{
    /**
     * Legacy static filenames mapped to their canonical collection slugs.
     */
    public const LEGACY_REDIRECTS = [
        'cotton-panjabi' => 'solid-cotton',
        'festive-panjabi' => 'silk-embroidery',
        'wedding-panjabi' => 'sherwani',
    ];

    /**
     * All product collections in display order.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function getCollections(): array
    {
        return [
            'cotton-applique' => [
                'slug' => 'cotton-applique',
                'title' => 'Cotton Appliqué Embroidery',
                'bangla' => 'সুতির অ্যাপ্লিক',
                'banner' => 'cotton-applique',
                'featured_image' => 'assets/images/products/Cotton_applique_embroidery/2.jpeg',
                'featured_title' => 'Cotton Appliqué Embroidery · 02',
                'items' => [
                    ['title' => 'Cotton Appliqué Embroidery · 01', 'image' => 'assets/images/products/Cotton_applique_embroidery/1.jpeg'],
                    ['title' => 'Cotton Appliqué Embroidery · 02', 'image' => 'assets/images/products/Cotton_applique_embroidery/2.jpeg'],
                    ['title' => 'Cotton Appliqué Embroidery · 03', 'image' => 'assets/images/products/Cotton_applique_embroidery/3.jpeg'],
                    ['title' => 'Cotton Appliqué Embroidery · 04', 'image' => 'assets/images/products/Cotton_applique_embroidery/4.jpeg'],
                    ['title' => 'Cotton Appliqué Embroidery · 05', 'image' => 'assets/images/products/Cotton_applique_embroidery/5.jpeg'],
                ],
            ],
            'jamdani' => [
                'slug' => 'jamdani',
                'title' => 'Jamdani Varieties',
                'bangla' => 'জামদানি',
                'banner' => 'jamdani',
                'featured_image' => 'assets/images/products/Jamdani_varieties/2.jpeg',
                'featured_title' => 'Jamdani Varieties · 02',
                'items' => [
                    ['title' => 'Jamdani Varieties · 01', 'image' => 'assets/images/products/Jamdani_varieties/1.jpeg'],
                    ['title' => 'Jamdani Varieties · 02', 'image' => 'assets/images/products/Jamdani_varieties/2.jpeg'],
                    ['title' => 'Jamdani Varieties · 03', 'image' => 'assets/images/products/Jamdani_varieties/3.jpeg'],
                    ['title' => 'Jamdani Varieties · 04', 'image' => 'assets/images/products/Jamdani_varieties/4.jpeg'],
                ],
            ],
            'sherwani' => [
                'slug' => 'sherwani',
                'title' => 'Sherwani',
                'bangla' => 'শেরওয়ানি',
                'banner' => 'sherwani',
                'featured_image' => 'assets/images/products/Sherowani/2.jpeg',
                'featured_title' => 'Sherwani · 02',
                'items' => [
                    ['title' => 'Sherwani · 01', 'image' => 'assets/images/products/Sherowani/1.jpeg'],
                    ['title' => 'Sherwani · 02', 'image' => 'assets/images/products/Sherowani/2.jpeg'],
                    ['title' => 'Sherwani · 03', 'image' => 'assets/images/products/Sherowani/3.jpeg'],
                    ['title' => 'Sherwani · 04', 'image' => 'assets/images/products/Sherowani/4.jpeg'],
                    ['title' => 'Sherwani · 05', 'image' => 'assets/images/products/Sherowani/5.jpeg'],
                ],
            ],
            'silk-embroidery' => [
                'slug' => 'silk-embroidery',
                'title' => 'Silk Embroidery',
                'bangla' => 'সিল্কের কারুকাজ',
                'banner' => 'silk-embroidery',
                'featured_image' => 'assets/images/products/Silk_embroidery/2.jpeg',
                'featured_title' => 'Silk Embroidery · 02',
                'items' => [
                    ['title' => 'Silk Embroidery · 01', 'image' => 'assets/images/products/Silk_embroidery/1.jpeg'],
                    ['title' => 'Silk Embroidery · 02', 'image' => 'assets/images/products/Silk_embroidery/2.jpeg'],
                    ['title' => 'Silk Embroidery · 03', 'image' => 'assets/images/products/Silk_embroidery/3.jpeg'],
                    ['title' => 'Silk Embroidery · 04', 'image' => 'assets/images/products/Silk_embroidery/4.jpeg'],
                ],
            ],
            'v-neck' => [
                'slug' => 'v-neck',
                'title' => 'V-Neck Work',
                'bangla' => 'ভি-নেকের কাজ',
                'banner' => 'v-neck',
                'featured_image' => 'assets/images/products/V-Neck-Work/2.jpeg',
                'featured_title' => 'V-Neck Work · 02',
                'items' => [
                    ['title' => 'V-Neck Work · 01', 'image' => 'assets/images/products/V-Neck-Work/1.jpeg'],
                    ['title' => 'V-Neck Work · 02', 'image' => 'assets/images/products/V-Neck-Work/2.jpeg'],
                    ['title' => 'V-Neck Work · 03', 'image' => 'assets/images/products/V-Neck-Work/3.jpeg'],
                    ['title' => 'V-Neck Work · 04', 'image' => 'assets/images/products/V-Neck-Work/4.jpeg'],
                ],
            ],
            'white-varieties' => [
                'slug' => 'white-varieties',
                'title' => 'White Varieties',
                'bangla' => 'সাদার বাহার',
                'banner' => 'white-varieties',
                'featured_image' => 'assets/images/products/White_varieties/2.jpeg',
                'featured_title' => 'White Varieties · 02',
                'items' => [
                    ['title' => 'White Varieties · 01', 'image' => 'assets/images/products/White_varieties/1.jpeg'],
                    ['title' => 'White Varieties · 02', 'image' => 'assets/images/products/White_varieties/2.jpeg'],
                    ['title' => 'White Varieties · 03', 'image' => 'assets/images/products/White_varieties/3.jpeg'],
                    ['title' => 'White Varieties · 04', 'image' => 'assets/images/products/White_varieties/4.jpeg'],
                ],
            ],
            'solid-cotton' => [
                'slug' => 'solid-cotton',
                'title' => 'Solid Colour Cotton',
                'bangla' => 'একরঙা সুতি',
                'banner' => 'solid-cotton',
                'featured_image' => 'assets/images/products/cotton-soild-colour/2.jpeg',
                'featured_title' => 'Solid Colour Cotton · 02',
                'items' => [
                    ['title' => 'Solid Colour Cotton · 01', 'image' => 'assets/images/products/cotton-soild-colour/1.jpeg'],
                    ['title' => 'Solid Colour Cotton · 02', 'image' => 'assets/images/products/cotton-soild-colour/2.jpeg'],
                    ['title' => 'Solid Colour Cotton · 03', 'image' => 'assets/images/products/cotton-soild-colour/3.jpeg'],
                    ['title' => 'Solid Colour Cotton · 04', 'image' => 'assets/images/products/cotton-soild-colour/4.jpeg'],
                    ['title' => 'Solid Colour Cotton · 05', 'image' => 'assets/images/products/cotton-soild-colour/5.jpeg'],
                    ['title' => 'Solid Colour Cotton · 06', 'image' => 'assets/images/products/cotton-soild-colour/6.jpeg'],
                ],
            ],
            'printed' => [
                'slug' => 'printed',
                'title' => 'Printed',
                'bangla' => 'ছাপা নকশা',
                'banner' => 'printed',
                'featured_image' => 'assets/images/products/printed/2.jpeg',
                'featured_title' => 'Printed · 02',
                'items' => [
                    ['title' => 'Printed · 01', 'image' => 'assets/images/products/printed/1.jpeg'],
                    ['title' => 'Printed · 02', 'image' => 'assets/images/products/printed/2.jpeg'],
                    ['title' => 'Printed · 03', 'image' => 'assets/images/products/printed/3.jpeg'],
                    ['title' => 'Printed · 04', 'image' => 'assets/images/products/printed/4.jpeg'],
                ],
            ],
            'self-work' => [
                'slug' => 'self-work',
                'title' => 'Self Work',
                'bangla' => 'সেল্‌ফ ওয়ার্ক',
                'banner' => 'self-work',
                'featured_image' => 'assets/images/products/self_work/2.jpeg',
                'featured_title' => 'Self Work · 02',
                'items' => [
                    ['title' => 'Self Work · 01', 'image' => 'assets/images/products/self_work/1.jpeg'],
                    ['title' => 'Self Work · 02', 'image' => 'assets/images/products/self_work/2.jpeg'],
                    ['title' => 'Self Work · 03', 'image' => 'assets/images/products/self_work/3.jpeg'],
                ],
            ],
        ];
    }

    /**
     * Find a single collection by slug.
     *
     * @param string $slug Collection slug.
     * @return array<string, mixed>|null
     */
    public static function getCollection(string $slug): ?array
    {
        $collections = self::getCollections();

        return $collections[$slug] ?? null;
    }

    /**
     * Hero carousel slides for the home page.
     *
     * @return array<int, array<string, string>>
     */
    public static function getHeroSlides(): array
    {
        return [
            ['label' => 'Punjabi Gharana', 'href' => '#stores', 'banner' => 'bengal-storefront', 'alt' => 'Punjabi Gharana — Visit our stores'],
            ['label' => 'Jamdani Varieties', 'slug' => 'jamdani', 'banner' => 'bengal-jamdani', 'alt' => 'Jamdani Varieties — View collection'],
            ['label' => 'Silk Embroidery', 'slug' => 'silk-embroidery', 'banner' => 'bengal-silk-embroidery', 'alt' => 'Silk Embroidery — View collection'],
            ['label' => 'Cotton Appliqué Embroidery', 'slug' => 'cotton-applique', 'banner' => 'bengal-cotton-applique', 'alt' => 'Cotton Appliqué Embroidery — View collection'],
            ['label' => 'Sherwani', 'slug' => 'sherwani', 'banner' => 'bengal-sherwani', 'alt' => 'Sherwani — View collection'],
            ['label' => 'White Varieties', 'slug' => 'white-varieties', 'banner' => 'bengal-white-varieties', 'alt' => 'White Varieties — View collection'],
            ['label' => 'Printed', 'slug' => 'printed', 'banner' => 'bengal-printed', 'alt' => 'Printed — View collection'],
            ['label' => 'V-Neck Work', 'slug' => 'v-neck', 'banner' => 'bengal-v-neck', 'alt' => 'V-Neck Work — View collection'],
            ['label' => 'Solid Colour Cotton', 'slug' => 'solid-cotton', 'banner' => 'bengal-solid-cotton', 'alt' => 'Solid Colour Cotton — View collection'],
            ['label' => 'Self Work', 'slug' => 'self-work', 'banner' => 'bengal-self-work', 'alt' => 'Self Work — View collection'],
        ];
    }

    /**
     * Gallery tiles for the home page album section.
     *
     * @return array<int, array<string, string>>
     */
    public static function getGalleryTiles(): array
    {
        return [
            ['group' => 'Cotton Appliqué Embroidery', 'image' => 'assets/images/products/Cotton_applique_embroidery/1.jpeg', 'label' => 'Cotton Appliqué Embroidery · 01'],
            ['group' => 'Jamdani Varieties', 'image' => 'assets/images/products/Jamdani_varieties/1.jpeg', 'label' => 'Jamdani Varieties · 01'],
            ['group' => 'Sherwani', 'image' => 'assets/images/products/Sherowani/1.jpeg', 'label' => 'Sherwani · 01'],
            ['group' => 'Silk Embroidery', 'image' => 'assets/images/products/Silk_embroidery/1.jpeg', 'label' => 'Silk Embroidery · 01'],
            ['group' => 'V-Neck Work', 'image' => 'assets/images/products/V-Neck-Work/1.jpeg', 'label' => 'V-Neck Work · 01'],
            ['group' => 'White Varieties', 'image' => 'assets/images/products/White_varieties/1.jpeg', 'label' => 'White Varieties · 01'],
            ['group' => 'Solid Colour Cotton', 'image' => 'assets/images/products/cotton-soild-colour/1.jpeg', 'label' => 'Solid Colour Cotton · 01'],
            ['group' => 'Printed', 'image' => 'assets/images/products/printed/1.jpeg', 'label' => 'Printed · 01'],
            ['group' => 'Self Work', 'image' => 'assets/images/products/self_work/1.jpeg', 'label' => 'Self Work · 01'],
            ['group' => 'Cotton Appliqué Embroidery', 'image' => 'assets/images/products/Cotton_applique_embroidery/3.jpeg', 'label' => 'Cotton Appliqué Embroidery · 03'],
            ['group' => 'Jamdani Varieties', 'image' => 'assets/images/products/Jamdani_varieties/3.jpeg', 'label' => 'Jamdani Varieties · 03'],
            ['group' => 'Sherwani', 'image' => 'assets/images/products/Sherowani/3.jpeg', 'label' => 'Sherwani · 03'],
            ['group' => 'Silk Embroidery', 'image' => 'assets/images/products/Silk_embroidery/3.jpeg', 'label' => 'Silk Embroidery · 03'],
            ['group' => 'V-Neck Work', 'image' => 'assets/images/products/V-Neck-Work/3.jpeg', 'label' => 'V-Neck Work · 03'],
            ['group' => 'White Varieties', 'image' => 'assets/images/products/White_varieties/3.jpeg', 'label' => 'White Varieties · 03'],
            ['group' => 'Solid Colour Cotton', 'image' => 'assets/images/products/cotton-soild-colour/3.jpeg', 'label' => 'Solid Colour Cotton · 03'],
            ['group' => 'Printed', 'image' => 'assets/images/products/printed/3.jpeg', 'label' => 'Printed · 03'],
            ['group' => 'Self Work', 'image' => 'assets/images/products/self_work/3.jpeg', 'label' => 'Self Work · 03'],
            ['group' => 'Our Stores', 'image' => 'assets/images/enhanced/front-6.webp', 'label' => 'Evening lights'],
            ['group' => 'Our Stores', 'image' => 'assets/images/enhanced/front-4.webp', 'label' => 'Inside the shop'],
            ['group' => 'Our Stores', 'image' => 'assets/images/enhanced/front-8.webp', 'label' => 'Shop entrance'],
            ['group' => 'Our Stores', 'image' => 'assets/images/enhanced/front-9.webp', 'label' => 'Window display'],
        ];
    }

    /**
     * Store branch links for the stores section and footer.
     *
     * @return array<int, array<string, string>>
     */
    public static function getStoreLinks(): array
    {
        return [
            [
                'city' => 'Singur',
                'name' => 'Punjabi Museum',
                'url' => 'https://www.google.com/maps/search/?api=1&query=Punjabi+Gharana+Singur+West+Bengal',
                'aria' => 'Find Punjabi Gharana in Singur on Google Maps',
            ],
            [
                'city' => 'Singur',
                'name' => 'Punjabi Gharana',
                'url' => 'https://www.google.com/maps/search/?api=1&query=Punjabi+Gharana+Singur+West+Bengal',
                'aria' => 'Find Punjabi Gharana in Singur on Google Maps',
            ],
            [
                'city' => 'Aarambag',
                'name' => 'Punjabi Gharana',
                'url' => 'https://www.google.com/maps/search/?api=1&query=Punjabi+Gharana+Aarambag+West+Bengal',
                'aria' => 'Find Punjabi Gharana in Aarambag on Google Maps',
            ],
            [
                'city' => 'Tamluk',
                'name' => 'Panjabi Museum',
                'url' => 'https://www.google.com/maps/search/?api=1&query=Panjabi+Museum+Tamluk+West+Bengal',
                'aria' => 'Find Panjabi Museum in Tamluk on Google Maps',
            ],
        ];
    }

    /**
     * Contact page store cards with embedded map URLs.
     *
     * @return array<int, array<string, string>>
     */
    public static function getContactStores(): array
    {
        return [
            [
                'brand' => 'Punjabi Gharana',
                'city' => 'Singur',
                'region' => 'Hooghly West Bengal, India',
                'aria' => 'Singur area map',
                'embed' => 'https://www.google.com/maps?q=Singur+Hooghly+West+Bengal+India&z=14&output=embed',
                'maps_url' => 'https://www.google.com/maps/search/?api=1&query=Punjabi+Gharana+Singur+Hooghly+West+Bengal+India',
            ],
            [
                'brand' => 'Punjabi Gharana',
                'city' => 'Aarambag',
                'region' => 'Hooghly West Bengal, India',
                'aria' => 'Aarambag area map',
                'embed' => 'https://www.google.com/maps?q=Arambagh+Hooghly+West+Bengal+India&z=14&output=embed',
                'maps_url' => 'https://www.google.com/maps/search/?api=1&query=Punjabi+Gharana+Arambagh+Hooghly+West+Bengal+India',
            ],
            [
                'brand' => 'Panjabi Museum',
                'city' => 'Tamluk',
                'region' => 'Purba Medinipur West Bengal, India',
                'aria' => 'Tamluk area map',
                'embed' => 'https://www.google.com/maps?q=Tamluk+Purba+Medinipur+West+Bengal+India&z=14&output=embed',
                'maps_url' => 'https://www.google.com/maps/search/?api=1&query=Panjabi+Museum+Tamluk+Purba+Medinipur+West+Bengal+India',
            ],
        ];
    }
}
