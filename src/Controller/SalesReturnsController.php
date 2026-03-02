<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * SalesReturns Controller
 *
 * @property \App\Model\Table\SalesReturnsTable $SalesReturns
 * @method \App\Model\Entity\SalesReturn[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class SalesReturnsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['SalesOrders'],
        ];
        $salesReturns = $this->paginate($this->SalesReturns);

        $this->set(compact('salesReturns'));
    }

    /**
     * View method
     *
     * @param string|null $id Sales Return id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $salesReturn = $this->SalesReturns->get($id, [
            'contain' => ['SalesOrders'],
        ]);

        $this->set(compact('salesReturn'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $salesReturn = $this->SalesReturns->newEmptyEntity();
        if ($this->request->is('post')) {
            $salesReturn = $this->SalesReturns->patchEntity($salesReturn, $this->request->getData());
            if ($this->SalesReturns->save($salesReturn)) {
                $this->Flash->success(__('The sales return has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The sales return could not be saved. Please, try again.'));
        }
        $salesOrders = $this->SalesReturns->SalesOrders->find('list', ['limit' => 200])->all();
        $this->set(compact('salesReturn', 'salesOrders'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Sales Return id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $salesReturn = $this->SalesReturns->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $salesReturn = $this->SalesReturns->patchEntity($salesReturn, $this->request->getData());
            if ($this->SalesReturns->save($salesReturn)) {
                $this->Flash->success(__('The sales return has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The sales return could not be saved. Please, try again.'));
        }
        $salesOrders = $this->SalesReturns->SalesOrders->find('list', ['limit' => 200])->all();
        $this->set(compact('salesReturn', 'salesOrders'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Sales Return id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $salesReturn = $this->SalesReturns->get($id);
        if ($this->SalesReturns->delete($salesReturn)) {
            $this->Flash->success(__('The sales return has been deleted.'));
        } else {
            $this->Flash->error(__('The sales return could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
