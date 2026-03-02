<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\SalesReturnsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\SalesReturnsTable Test Case
 */
class SalesReturnsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\SalesReturnsTable
     */
    protected $SalesReturns;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected $fixtures = [
        'app.SalesReturns',
        'app.SalesOrders',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('SalesReturns') ? [] : ['className' => SalesReturnsTable::class];
        $this->SalesReturns = $this->getTableLocator()->get('SalesReturns', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->SalesReturns);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\SalesReturnsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \App\Model\Table\SalesReturnsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
