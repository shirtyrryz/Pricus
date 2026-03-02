<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateVehicleModels extends AbstractMigration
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
        $table = $this->table('vehicle_models');
        $table
        ->addColumn('brand', 'string', ['limit' => 255])
        ->addColumn('model_name', 'string', ['limit' => 255])
        ->addColumn('price', 'biginteger')
        ->create();
    }
}
