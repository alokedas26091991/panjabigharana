<?php
declare(strict_types=1);

use App\Model\CatalogRepository;
use Migrations\BaseMigration;

class SeedInitialCatalog extends BaseMigration
{
    public function up(): void
    {
        $now = date('Y-m-d H:i:s');
        $collections = CatalogRepository::getCollections();

        $categoriesTable = $this->table('categories');
        $productsTable = $this->table('products');

        $catOrder = 1;
        $categoryId = 1;
        $categoryRows = [];
        $productRows = [];

        foreach ($collections as $slug => $col) {
            $categoryRows[] = [
                'id' => $categoryId,
                'name' => $col['title'],
                'slug' => $slug,
                'bangla_name' => $col['bangla'],
                'banner' => $col['banner'],
                'description' => $col['title'] . ' collection by Punjabi Gharana.',
                'sort_order' => $catOrder++,
                'is_active' => true,
                'created' => $now,
                'modified' => $now,
            ];

            $prodOrder = 1;
            foreach ($col['items'] as $item) {
                $productRows[] = [
                    'category_id' => $categoryId,
                    'name' => $item['title'],
                    'description' => 'Ask us about colours, sizing and custom details for this design.',
                    'image' => $item['image'],
                    'is_featured' => ($item['image'] === $col['featured_image']),
                    'sort_order' => $prodOrder++,
                    'is_active' => true,
                    'created' => $now,
                    'modified' => $now,
                ];
            }

            $categoryId++;
        }

        $categoriesTable->insert($categoryRows)->saveData();
        $productsTable->insert($productRows)->saveData();

        $this->table('admin_users')->insert([
            [
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'name' => 'Punjabi Gharana Admin',
                'created' => $now,
                'modified' => $now,
            ],
        ])->saveData();
    }

    public function down(): void
    {
        $this->execute('DELETE FROM products');
        $this->execute('DELETE FROM categories');
        $this->execute('DELETE FROM admin_users');
    }
}
