<?php
declare(strict_types=1);

namespace App\Controller\Admin;

/**
 * Admin Dashboard controller.
 */
class DashboardController extends AppController
{
    public function index(): void
    {
        $categoriesTable = $this->fetchTable('Categories');
        $productsTable = $this->fetchTable('Products');
        $enquiriesTable = $this->fetchTable('Enquiries');

        $totalCategories = $categoriesTable->find()->count();
        $activeCategories = $categoriesTable->find()->where(['is_active' => true])->count();
        $totalProducts = $productsTable->find()->count();
        $featuredProducts = $productsTable->find()->where(['is_featured' => true, 'is_active' => true])->count();
        $newEnquiries = $enquiriesTable->find()->where(['status' => 'new'])->count();

        $recentProducts = $productsTable->find()
            ->contain(['Categories'])
            ->orderBy(['Products.modified' => 'DESC', 'Products.id' => 'DESC'])
            ->limit(8)
            ->all();

        $this->set(compact(
            'totalCategories',
            'activeCategories',
            'totalProducts',
            'featuredProducts',
            'newEnquiries',
            'recentProducts'
        ));
    }
}
