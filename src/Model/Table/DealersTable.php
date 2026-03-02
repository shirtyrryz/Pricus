<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Dealers Model
 *
 * @property \App\Model\Table\DealerGroupsTable&\Cake\ORM\Association\BelongsTo $DealerGroups
 * @property \App\Model\Table\CreditLimitsTable&\Cake\ORM\Association\HasMany $CreditLimits
 * @property \App\Model\Table\EmployeesTable&\Cake\ORM\Association\HasMany $Employees
 * @property \App\Model\Table\SalesOrdersTable&\Cake\ORM\Association\HasMany $SalesOrders
 * @property \App\Model\Table\VehiclesTable&\Cake\ORM\Association\HasMany $Vehicles
 *
 * @method \App\Model\Entity\Dealer newEmptyEntity()
 * @method \App\Model\Entity\Dealer newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Dealer[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Dealer get($primaryKey, $options = [])
 * @method \App\Model\Entity\Dealer findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Dealer patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Dealer[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Dealer|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Dealer saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Dealer[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Dealer[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Dealer[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Dealer[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class DealersTable extends Table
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

        $this->setTable('dealers');
        $this->setDisplayField('dealer_name');
        $this->setPrimaryKey('id');

        $this->belongsTo('DealerGroups', [
            'foreignKey' => 'group_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('CreditLimits', [
            'foreignKey' => 'dealer_id',
        ]);
        $this->hasMany('Employees', [
            'foreignKey' => 'dealer_id',
        ]);
        $this->hasMany('SalesOrders', [
            'foreignKey' => 'dealer_id',
        ]);
        $this->hasMany('Vehicles', [
            'foreignKey' => 'dealer_id',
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
            ->integer('group_id')
            ->notEmptyString('group_id');

        $validator
            ->scalar('dealer_name')
            ->maxLength('dealer_name', 255)
            ->requirePresence('dealer_name', 'create')
            ->notEmptyString('dealer_name');

        $validator
            ->scalar('address')
            ->allowEmptyString('address');

        $validator
            ->scalar('city')
            ->maxLength('city', 255)
            ->requirePresence('city', 'create')
            ->notEmptyString('city');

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
        $rules->add($rules->existsIn('group_id', 'DealerGroups'), ['errorField' => 'group_id']);

        return $rules;
    }
}
