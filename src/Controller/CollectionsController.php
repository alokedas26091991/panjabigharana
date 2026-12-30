<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\CatalogRepository;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;

/**
 * Serves product collection pages from the database and legacy collection redirects.
 */
class CollectionsController extends AppController
{
    /**
     * Display a product collection by slug, or redirect legacy slugs.
     *
     * @param string $slug Collection slug.
     * @return \Cake\Http\Response|null
     */
    public function view(string $slug): ?Response
    {
        $slug = preg_replace('/\.html$/', '', $slug) ?? $slug;

        if (isset(CatalogRepository::LEGACY_REDIRECTS[$slug])) {
            return $this->redirect('/' . CatalogRepository::LEGACY_REDIRECTS[$slug], 301);
        }

        $categoriesTable = $this->fetchTable('Categories');
        $category = $categoriesTable->find()
            ->where(['Categories.slug' => $slug, 'Categories.is_active' => true])
            ->contain([
                'Products' => function ($q) {
                    return $q
                        ->where(['Products.is_active' => true])
                        ->orderBy(['Products.sort_order' => 'ASC', 'Products.id' => 'ASC']);
                },
            ])
            ->first();

        if ($category === null) {
            throw new NotFoundException('Collection not found.');
        }

        $this->set([
            'pageTitle' => $category->name . ' | Punjabi Gharana',
            'currentPage' => 'collection',
            'currentSlug' => $slug,
            'category' => $category,
        ]);

        return null;
    }
}
