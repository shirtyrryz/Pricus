<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * CreditLimits Controller
 *
 * @property \App\Model\Table\CreditLimitsTable $CreditLimits
 * @method \App\Model\Entity\CreditLimit[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class CreditLimitsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Dealers'],
        ];
        $creditLimits = $this->paginate($this->CreditLimits);

        $this->set(compact('creditLimits'));
    }

    /**
     * View method
     *
     * @param string|null $id Credit Limit id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $creditLimit = $this->CreditLimits->get($id, [
            'contain' => ['Dealers'],
        ]);

        $this->set(compact('creditLimit'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $creditLimit = $this->CreditLimits->newEmptyEntity();
        if ($this->request->is('post')) {
            $creditLimit = $this->CreditLimits->patchEntity($creditLimit, $this->request->getData());
            if ($this->CreditLimits->save($creditLimit)) {
                $this->Flash->success(__('The credit limit has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The credit limit could not be saved. Please, try again.'));
        }
        $dealers = $this->CreditLimits->Dealers->find('list', ['limit' => 200])->all();
        $this->set(compact('creditLimit', 'dealers'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Credit Limit id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $creditLimit = $this->CreditLimits->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $creditLimit = $this->CreditLimits->patchEntity($creditLimit, $this->request->getData());
            if ($this->CreditLimits->save($creditLimit)) {
                $this->Flash->success(__('The credit limit has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The credit limit could not be saved. Please, try again.'));
        }
        $dealers = $this->CreditLimits->Dealers->find('list', ['limit' => 200])->all();
        $this->set(compact('creditLimit', 'dealers'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Credit Limit id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $creditLimit = $this->CreditLimits->get($id);
        if ($this->CreditLimits->delete($creditLimit)) {
            $this->Flash->success(__('The credit limit has been deleted.'));
        } else {
            $this->Flash->error(__('The credit limit could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
