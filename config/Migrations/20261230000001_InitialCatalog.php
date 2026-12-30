<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class InitialCatalog extends BaseMigration
{
    /**
     * Create categories, products, and admin_users tables.
     *
     * @return void
     */
    public function change(): void
    {
        $this->table('categories')
            ->addColumn('name', 'string', ['limit' => 120, 'null' => false])
            ->addColumn('slug', 'string', ['limit' => 120, 'null' => false])
            ->addColumn('bangla_name', 'string', ['limit' => 120, 'null' => true])
            ->addColumn('banner', 'string', ['limit' => 255, 'null' => true])
            ->addColumn('description', 'text', ['null' => true])
            ->addColumn('sort_order', 'integer', ['default' => 0, 'null' => false])
            ->addColumn('is_active', 'boolean', ['default' => true, 'null' => false])
            ->addColumn('created', 'datetime', ['null' => true])
            ->addColumn('modified', 'datetime', ['null' => true])
            ->addIndex(['slug'], ['unique' => true])
            ->create();

        $this->table('products')
            ->addColumn('category_id', 'integer', ['null' => false])
            ->addColumn('name', 'string', ['limit' => 160, 'null' => false])
            ->addColumn('description', 'text', ['null' => true])
            ->addColumn('image', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('is_featured', 'boolean', ['default' => false, 'null' => false])
            ->addColumn('sort_order', 'integer', ['default' => 0, 'null' => false])
            ->addColumn('is_active', 'boolean', ['default' => true, 'null' => false])
            ->addColumn('created', 'datetime', ['null' => true])
            ->addColumn('modified', 'datetime', ['null' => true])
            ->addIndex(['category_id'])
            ->addForeignKey('category_id', 'categories', 'id', ['delete' => 'CASCADE', 'update' => 'CASCADE'])
            ->create();

        $this->table('admin_users')
            ->addColumn('username', 'string', ['limit' => 80, 'null' => false])
            ->addColumn('password', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('name', 'string', ['limit' => 120, 'null' => false])
            ->addColumn('created', 'datetime', ['null' => true])
            ->addColumn('modified', 'datetime', ['null' => true])
            ->addIndex(['username'], ['unique' => true])
            ->create();
    }
}
