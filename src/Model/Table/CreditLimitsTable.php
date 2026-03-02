<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * CreditLimits Model
 *
 * @property \App\Model\Table\DealersTable&\Cake\ORM\Association\BelongsTo $Dealers
 *
 * @method \App\Model\Entity\CreditLimit newEmptyEntity()
 * @method \App\Model\Entity\CreditLimit newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\CreditLimit[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\CreditLimit get($primaryKey, $options = [])
 * @method \App\Model\Entity\CreditLimit findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\CreditLimit patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\CreditLimit[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\CreditLimit|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\CreditLimit saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\CreditLimit[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\CreditLimit[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\CreditLimit[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\CreditLimit[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class CreditLimitsTable extends Table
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

        $this->setTable('credit_limits');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Dealers', [
            'foreignKey' => 'dealer_id',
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
            ->integer('dealer_id')
            ->notEmptyString('dealer_id');

        $validator
            ->requirePresence('limit_amount', 'create')
            ->notEmptyString('limit_amount');

        $validator
            ->date('effective_date')
            ->requirePresence('effective_date', 'create')
            ->notEmptyDate('effective_date');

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
        $rules->add($rules->existsIn('dealer_id', 'Dealers'), ['errorField' => 'dealer_id']);

        return $rules;
    }
}
