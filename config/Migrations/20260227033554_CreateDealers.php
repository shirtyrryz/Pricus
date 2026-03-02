<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateDealers extends AbstractMigration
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
        $table = $this->table('dealers');
        $table
        ->addColumn('group_id', 'integer', ['limit' => 11])
        ->addColumn('dealer_name', 'string', ['limit' => 255])
        ->addColumn('address', 'text', ['null' => true])
        ->addColumn('city', 'string', ['limit' => 255])
        ->addForeignKey('group_id', 'dealer_groups', 'id', ['delete'=> 'CASCADE','update'=> 'CASCADE'])
        ->create();
    }
}
