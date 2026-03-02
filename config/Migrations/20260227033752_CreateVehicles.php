<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateVehicles extends AbstractMigration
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
        $table = $this->table('vehicles');
        $table
        ->addColumn('dealer_id','integer')
        ->addColumn('model_id','integer')
        ->addColumn('vin_number','string', ['limit'=> 255])
        ->addColumn('color','string', ['limit'=> 255])
        ->addColumn('status','string', ['limit'=> 255])
        ->addForeignKey('dealer_id', 'dealers', 'id', ['delete'=> 'CASCADE','update'=> 'CASCADE'])
        ->addForeignKey('model_id', 'vehicle_models', 'id', ['delete'=> 'CASCADE','update'=> 'CASCADE'])
        ->create();
    }
}
