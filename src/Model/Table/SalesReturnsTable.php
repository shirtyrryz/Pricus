<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * SalesReturns Model
 *
 * @property \App\Model\Table\SalesOrdersTable&\Cake\ORM\Association\BelongsTo $SalesOrders
 *
 * @method \App\Model\Entity\SalesReturn newEmptyEntity()
 * @method \App\Model\Entity\SalesReturn newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\SalesReturn[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\SalesReturn get($primaryKey, $options = [])
 * @method \App\Model\Entity\SalesReturn findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\SalesReturn patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\SalesReturn[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\SalesReturn|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\SalesReturn saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\SalesReturn[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\SalesReturn[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\SalesReturn[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\SalesReturn[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class SalesReturnsTable extends Table
{
    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('sales_returns');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('SalesOrders', [
            'foreignKey' => 'sales_order_id',
            'joinType' => 'INNER',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('sales_order_id')
            ->notEmptyString('sales_order_id');

        $validator
            ->date('return_date')
            ->requirePresence('return_date', 'create')
            ->notEmptyDate('return_date');

        $validator
            ->requirePresence('refund_amount', 'create')
            ->notEmptyString('refund_amount');

        $validator
            ->scalar('reason')
            ->requirePresence('reason', 'create')
            ->notEmptyString('reason');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('sales_order_id', 'SalesOrders'), ['errorField' => 'sales_order_id']);

        return $rules;
    }
}
