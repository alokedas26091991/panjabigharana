<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\CatalogRepository;

/**
 * Serves the main informational pages: Home, About Us, and Contact Us.
 */
class PagesController extends AppController
{
    /**
     * Home page.
     *
     * @return void
     */
    public function home(): void
    {
        $productsTable = $this->fetchTable('Products');
        $featuredProducts = $productsTable->find()
            ->contain(['Categories'])
            ->where([
                'Products.is_active' => true,
                'Products.is_featured' => true,
                'Categories.is_active' => true,
            ])
            ->orderBy([
                'Categories.sort_order' => 'ASC',
                'Products.sort_order' => 'ASC',
                'Products.id' => 'ASC',
            ])
            ->all();

        $this->set([
            'pageTitle' => 'Punjabi Gharana | Singur, Aarambag & Tamluk',
            'currentPage' => 'home',
            'currentSlug' => null,
            'heroSlides' => CatalogRepository::getHeroSlides(),
            'galleryTiles' => CatalogRepository::getGalleryTiles(),
            'featuredProducts' => $featuredProducts,
        ]);
    }

    /**
     * About Us page.
     *
     * @return void
     */
    public function about(): void
    {
        $this->set([
            'pageTitle' => 'About Panjabi Gharana | Punjabi Gharana',
            'currentPage' => 'about',
            'currentSlug' => null,
        ]);
    }

    /**
     * Contact Us page.
     *
     * @return void
     */
    public function contact(): void
    {
        $this->set([
            'pageTitle' => 'Contact Us | Punjabi Gharana',
            'currentPage' => 'contact',
            'currentSlug' => null,
            'contactStores' => CatalogRepository::getContactStores(),
        ]);
    }
}
