<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateSalesReturns extends AbstractMigration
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
        $table = $this->table('sales_returns');
        $table->addColumn('sales_order_id', 'integer')
              ->addColumn('return_date', 'date')
              ->addColumn('refund_amount', 'biginteger')
              ->addColumn('reason', 'text')
              ->addForeignKey('sales_order_id', 'sales_orders', 'id', ['delete' => 'CASCADE', 'update' => 'CASCADE'])
              ->create();
    }
}
