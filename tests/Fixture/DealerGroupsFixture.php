<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * DealerGroupsFixture
 */
class DealerGroupsFixture extends TestFixture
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
                'group_name' => 'Lorem ipsum dolor sit amet',
                'created_at' => '2026-03-02',
            ],
        ];
        parent::init();
    }
}
