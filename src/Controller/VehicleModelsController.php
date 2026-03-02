<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * VehicleModels Controller
 *
 * @property \App\Model\Table\VehicleModelsTable $VehicleModels
 * @method \App\Model\Entity\VehicleModel[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class VehicleModelsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $vehicleModels = $this->paginate($this->VehicleModels);

        $this->set(compact('vehicleModels'));
    }

    /**
     * View method
     *
     * @param string|null $id Vehicle Model id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $vehicleModel = $this->VehicleModels->get($id, [
            'contain' => [],
        ]);

        $this->set(compact('vehicleModel'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $vehicleModel = $this->VehicleModels->newEmptyEntity();
        if ($this->request->is('post')) {
            $vehicleModel = $this->VehicleModels->patchEntity($vehicleModel, $this->request->getData());
            if ($this->VehicleModels->save($vehicleModel)) {
                $this->Flash->success(__('The vehicle model has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The vehicle model could not be saved. Please, try again.'));
        }
        $this->set(compact('vehicleModel'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Vehicle Model id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $vehicleModel = $this->VehicleModels->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $vehicleModel = $this->VehicleModels->patchEntity($vehicleModel, $this->request->getData());
            if ($this->VehicleModels->save($vehicleModel)) {
                $this->Flash->success(__('The vehicle model has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The vehicle model could not be saved. Please, try again.'));
        }
        $this->set(compact('vehicleModel'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Vehicle Model id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $vehicleModel = $this->VehicleModels->get($id);
        if ($this->VehicleModels->delete($vehicleModel)) {
            $this->Flash->success(__('The vehicle model has been deleted.'));
        } else {
            $this->Flash->error(__('The vehicle model could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
