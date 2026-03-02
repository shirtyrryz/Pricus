<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\DealerGroupsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\DealerGroupsTable Test Case
 */
class DealerGroupsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\DealerGroupsTable
     */
    protected $DealerGroups;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected $fixtures = [
        'app.DealerGroups',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('DealerGroups') ? [] : ['className' => DealerGroupsTable::class];
        $this->DealerGroups = $this->getTableLocator()->get('DealerGroups', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->DealerGroups);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\DealerGroupsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
