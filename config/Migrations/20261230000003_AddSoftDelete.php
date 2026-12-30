<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class AddSoftDelete extends BaseMigration
{
    /**
     * Add nullable deleted timestamp column for soft deletes.
     *
     * @return void
     */
    public function change(): void
    {
        $this->table('categories')
            ->addColumn('deleted', 'datetime', ['null' => true, 'default' => null, 'after' => 'modified'])
            ->addIndex(['deleted'])
            ->update();

        $this->table('products')
            ->addColumn('deleted', 'datetime', ['null' => true, 'default' => null, 'after' => 'modified'])
            ->addIndex(['deleted'])
            ->update();
    }
}
