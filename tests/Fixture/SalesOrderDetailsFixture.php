<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * SalesOrderDetailsFixture
 */
class SalesOrderDetailsFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'sales_order_id' => 1,
                'vehicle_id' => 1,
                'price' => 1,
                'discount' => 1,
            ],
        ];
        parent::init();
    }
}
