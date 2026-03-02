<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateCreditLimits extends AbstractMigration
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
        $table = $this->table('credit_limits');
        $table
        ->addColumn('dealer_id', 'integer')
        ->addColumn('limit_amount', 'biginteger')
        ->addColumn('effective_date', 'date')
        ->addForeignKey('dealer_id', 'dealers', 'id', ['delete' => 'CASCADE', 'update' => 'CASCADE'])
        ->create();
    }
}
