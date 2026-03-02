<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateSalesOrderDetails extends AbstractMigration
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
        $table = $this->table('sales_order_details');
        $table
        ->addColumn('sales_order_id', 'integer')
        ->addColumn('vehicle_id', 'integer')
        ->addColumn('price', 'biginteger')
        ->addColumn('discount', 'biginteger', ['default' => 0])
        ->addForeignKey('sales_order_id', 'sales_orders', 'id', ['delete' => 'CASCADE', 'update' => 'CASCADE'])
        ->addForeignKey('vehicle_id', 'vehicles', 'id', ['delete' => 'RESTRICT', 'update' => 'CASCADE'])
        ->create();
    }
}
