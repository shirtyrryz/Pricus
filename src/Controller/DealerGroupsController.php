<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * DealerGroups Controller
 *
 * @property \App\Model\Table\DealerGroupsTable $DealerGroups
 * @method \App\Model\Entity\DealerGroup[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class DealerGroupsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $dealerGroups = $this->paginate($this->DealerGroups);

        $this->set(compact('dealerGroups'));
    }

    /**
     * View method
     *
     * @param string|null $id Dealer Group id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $dealerGroup = $this->DealerGroups->get($id, [
            'contain' => [],
        ]);

        $this->set(compact('dealerGroup'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $dealerGroup = $this->DealerGroups->newEmptyEntity();
        if ($this->request->is('post')) {
            $dealerGroup = $this->DealerGroups->patchEntity($dealerGroup, $this->request->getData());
            if ($this->DealerGroups->save($dealerGroup)) {
                $this->Flash->success(__('The dealer group has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The dealer group could not be saved. Please, try again.'));
        }
        $this->set(compact('dealerGroup'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Dealer Group id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $dealerGroup = $this->DealerGroups->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $dealerGroup = $this->DealerGroups->patchEntity($dealerGroup, $this->request->getData());
            if ($this->DealerGroups->save($dealerGroup)) {
                $this->Flash->success(__('The dealer group has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The dealer group could not be saved. Please, try again.'));
        }
        $this->set(compact('dealerGroup'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Dealer Group id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $dealerGroup = $this->DealerGroups->get($id);
        if ($this->DealerGroups->delete($dealerGroup)) {
            $this->Flash->success(__('The dealer group has been deleted.'));
        } else {
            $this->Flash->error(__('The dealer group could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
