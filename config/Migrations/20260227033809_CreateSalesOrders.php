<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateSalesOrders extends AbstractMigration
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
        $table = $this->table('sales_orders');
        $table
        ->addColumn('dealer_id','integer')
        ->addColumn('customer_id','integer')
        ->addColumn('employee_id','integer')
        ->addColumn('order_date','date')
        ->addColumn('total_amount','biginteger')
        ->addColumn('status','string', ['limit'=> 50, 'default'=> 'Pending'])
        ->addForeignKey('dealer_id', 'dealers', 'id', ['delete' => 'RESTRICT', 'update' => 'CASCADE'])
        ->addForeignKey('customer_id', 'customers', 'id', ['delete' => 'RESTRICT', 'update' => 'CASCADE'])
        ->addForeignKey('employee_id', 'employees', 'id', ['delete' => 'RESTRICT', 'update' => 'CASCADE'])
        ->create();
    }
}
