<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\CreditLimitsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\CreditLimitsTable Test Case
 */
class CreditLimitsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\CreditLimitsTable
     */
    protected $CreditLimits;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected $fixtures = [
        'app.CreditLimits',
        'app.Dealers',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('CreditLimits') ? [] : ['className' => CreditLimitsTable::class];
        $this->CreditLimits = $this->getTableLocator()->get('CreditLimits', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->CreditLimits);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\CreditLimitsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \App\Model\Table\CreditLimitsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
