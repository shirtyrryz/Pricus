<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateDealerGroups extends AbstractMigration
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
        $table = $this->table('dealer_groups');
        $table
        ->addColumn('group_name','string', [ 'limit'=> 255])
        ->addColumn('created_at','date')
        ->create();
    }
}
