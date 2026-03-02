<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * VehicleModels Model
 *
 * @method \App\Model\Entity\VehicleModel newEmptyEntity()
 * @method \App\Model\Entity\VehicleModel newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\VehicleModel[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\VehicleModel get($primaryKey, $options = [])
 * @method \App\Model\Entity\VehicleModel findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\VehicleModel patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\VehicleModel[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\VehicleModel|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\VehicleModel saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\VehicleModel[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\VehicleModel[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\VehicleModel[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\VehicleModel[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class VehicleModelsTable extends Table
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

        $this->setTable('vehicle_models');
        $this->setDisplayField('brand');
        $this->setPrimaryKey('id');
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
            ->scalar('brand')
            ->maxLength('brand', 255)
            ->requirePresence('brand', 'create')
            ->notEmptyString('brand');

        $validator
            ->scalar('model_name')
            ->maxLength('model_name', 255)
            ->requirePresence('model_name', 'create')
            ->notEmptyString('model_name');

        $validator
            ->requirePresence('price', 'create')
            ->notEmptyString('price');

        return $validator;
    }
}
