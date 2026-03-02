<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateInvoices extends AbstractMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/phinx/0/en/migrations.html#the-change-method
     * @return void
     */
    public function change(): void
    {
        $table = $this->table('invoices');
        $table->addColumn('sales_order_id', 'integer')
              ->addColumn('invoice_date', 'date')
              ->addColumn('due_date', 'date')
              ->addColumn('amount_due', 'biginteger')
              ->addForeignKey('sales_order_id', 'sales_orders', 'id', ['delete' => 'CASCADE', 'update' => 'CASCADE'])
              ->create();
    }
}
