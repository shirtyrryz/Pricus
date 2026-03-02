<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * SalesOrderDetails Controller
 *
 * @property \App\Model\Table\SalesOrderDetailsTable $SalesOrderDetails
 * @method \App\Model\Entity\SalesOrderDetail[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class SalesOrderDetailsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['SalesOrders', 'Vehicles'],
        ];
        $salesOrderDetails = $this->paginate($this->SalesOrderDetails);

        $this->set(compact('salesOrderDetails'));
    }

    /**
     * View method
     *
     * @param string|null $id Sales Order Detail id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $salesOrderDetail = $this->SalesOrderDetails->get($id, [
            'contain' => ['SalesOrders', 'Vehicles'],
        ]);

        $this->set(compact('salesOrderDetail'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $salesOrderDetail = $this->SalesOrderDetails->newEmptyEntity();
        if ($this->request->is('post')) {
            $salesOrderDetail = $this->SalesOrderDetails->patchEntity($salesOrderDetail, $this->request->getData());
            if ($this->SalesOrderDetails->save($salesOrderDetail)) {
                $this->Flash->success(__('The sales order detail has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The sales order detail could not be saved. Please, try again.'));
        }
        $salesOrders = $this->SalesOrderDetails->SalesOrders->find('list', ['limit' => 200])->all();
        $vehicles = $this->SalesOrderDetails->Vehicles->find('list', ['limit' => 200])->all();
        $this->set(compact('salesOrderDetail', 'salesOrders', 'vehicles'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Sales Order Detail id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $salesOrderDetail = $this->SalesOrderDetails->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $salesOrderDetail = $this->SalesOrderDetails->patchEntity($salesOrderDetail, $this->request->getData());
            if ($this->SalesOrderDetails->save($salesOrderDetail)) {
                $this->Flash->success(__('The sales order detail has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The sales order detail could not be saved. Please, try again.'));
        }
        $salesOrders = $this->SalesOrderDetails->SalesOrders->find('list', ['limit' => 200])->all();
        $vehicles = $this->SalesOrderDetails->Vehicles->find('list', ['limit' => 200])->all();
        $this->set(compact('salesOrderDetail', 'salesOrders', 'vehicles'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Sales Order Detail id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $salesOrderDetail = $this->SalesOrderDetails->get($id);
        if ($this->SalesOrderDetails->delete($salesOrderDetail)) {
            $this->Flash->success(__('The sales order detail has been deleted.'));
        } else {
            $this->Flash->error(__('The sales order detail could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
