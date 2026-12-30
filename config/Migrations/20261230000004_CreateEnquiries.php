<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateEnquiries extends BaseMigration
{
    /**
     * Create enquiries table for storing Quick Enquiry and Contact Us submissions.
     *
     * @return void
     */
    public function change(): void
    {
        $this->table('enquiries')
            ->addColumn('kind', 'string', ['limit' => 20, 'null' => false, 'default' => 'quick'])
            ->addColumn('name', 'string', ['limit' => 280, 'null' => false])
            ->addColumn('phone', 'string', ['limit' => 20, 'null' => false])
            ->addColumn('email', 'string', ['limit' => 120, 'null' => true])
            ->addColumn('store', 'string', ['limit' => 160, 'null' => true])
            ->addColumn('interest', 'string', ['limit' => 160, 'null' => true])
            ->addColumn('message', 'text', ['null' => true])
            ->addColumn('ip_address', 'string', ['limit' => 45, 'null' => true])
            ->addColumn('status', 'string', ['limit' => 20, 'null' => false, 'default' => 'new'])
            ->addColumn('email_sent', 'boolean', ['null' => false, 'default' => false])
            ->addColumn('created', 'datetime', ['null' => true])
            ->addColumn('modified', 'datetime', ['null' => true])
            ->addColumn('deleted', 'datetime', ['null' => true, 'default' => null])
            ->addIndex(['status'])
            ->addIndex(['deleted'])
            ->create();
    }
}
