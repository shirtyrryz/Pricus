<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * InvoicesFixture
 */
class InvoicesFixture extends TestFixture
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
                'invoice_date' => '2026-03-02',
                'due_date' => '2026-03-02',
                'amount_due' => 1,
            ],
        ];
        parent::init();
    }
}
