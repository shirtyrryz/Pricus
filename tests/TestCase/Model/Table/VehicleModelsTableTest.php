<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\VehicleModelsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\VehicleModelsTable Test Case
 */
class VehicleModelsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\VehicleModelsTable
     */
    protected $VehicleModels;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected $fixtures = [
        'app.VehicleModels',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('VehicleModels') ? [] : ['className' => VehicleModelsTable::class];
        $this->VehicleModels = $this->getTableLocator()->get('VehicleModels', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->VehicleModels);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\VehicleModelsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
