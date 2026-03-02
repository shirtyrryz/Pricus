<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CreditLimitsFixture
 */
class CreditLimitsFixture extends TestFixture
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
                'dealer_id' => 1,
                'limit_amount' => 1,
                'effective_date' => '2026-03-02',
            ],
        ];
        parent::init();
    }
}
