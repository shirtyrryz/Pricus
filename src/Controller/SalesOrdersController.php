<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * SalesOrders Controller
 *
 * @property \App\Model\Table\SalesOrdersTable $SalesOrders
 * @method \App\Model\Entity\SalesOrder[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class SalesOrdersController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Dealers', 'Customers', 'Employees'],
        ];
        $salesOrders = $this->paginate($this->SalesOrders);

        $this->set(compact('salesOrders'));
    }

    /**
     * View method
     *
     * @param string|null $id Sales Order id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $salesOrder = $this->SalesOrders->get($id, [
            'contain' => ['Dealers', 'Customers', 'Employees', 'Invoices', 'SalesOrderDetails', 'SalesReturns'],
        ]);

        $this->set(compact('salesOrder'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $salesOrder = $this->SalesOrders->newEmptyEntity();
        if ($this->request->is('post')) {
            $salesOrder = $this->SalesOrders->patchEntity($salesOrder, $this->request->getData());
            if ($this->SalesOrders->save($salesOrder)) {
                $this->Flash->success(__('The sales order has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The sales order could not be saved. Please, try again.'));
        }
        $dealers = $this->SalesOrders->Dealers->find('list', ['limit' => 200])->all();
        $customers = $this->SalesOrders->Customers->find('list', ['limit' => 200])->all();
        $employees = $this->SalesOrders->Employees->find('list', ['limit' => 200])->all();
        $this->set(compact('salesOrder', 'dealers', 'customers', 'employees'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Sales Order id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $salesOrder = $this->SalesOrders->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $salesOrder = $this->SalesOrders->patchEntity($salesOrder, $this->request->getData());
            if ($this->SalesOrders->save($salesOrder)) {
                $this->Flash->success(__('The sales order has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The sales order could not be saved. Please, try again.'));
        }
        $dealers = $this->SalesOrders->Dealers->find('list', ['limit' => 200])->all();
        $customers = $this->SalesOrders->Customers->find('list', ['limit' => 200])->all();
        $employees = $this->SalesOrders->Employees->find('list', ['limit' => 200])->all();
        $this->set(compact('salesOrder', 'dealers', 'customers', 'employees'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Sales Order id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $salesOrder = $this->SalesOrders->get($id);
        if ($this->SalesOrders->delete($salesOrder)) {
            $this->Flash->success(__('The sales order has been deleted.'));
        } else {
            $this->Flash->error(__('The sales order could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
