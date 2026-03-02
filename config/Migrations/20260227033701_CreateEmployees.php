<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateEmployees extends AbstractMigration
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
        $table = $this->table('employees');
        $table
        ->addColumn('dealer_id', 'integer')
        ->addColumn('name','string', ['limit'=> 100])
        ->addColumn('role','string', ['limit'=> 50])
        ->addForeignKey('dealer_id', 'dealers', 'id', ['delete'=> 'CASCADE','update'=> 'CASCADE'])
        ->create();
    }
}
