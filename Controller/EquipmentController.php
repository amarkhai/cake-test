<?php

App::uses('AppController', 'Controller');
App::uses('User', 'Model');

/**
 * Equipment Controller
 *
 * @property Equipment $Equipment
 * @property PaginatorComponent $Paginator
 */
class EquipmentController extends AppController
{

    /**
     * Components
     *
     * @var array
     */
    public $components = ['Paginator'];

    /**
     * index method
     *
     * @return void
     */
    public function index()
    {
        $isAdmin = User::isAdmin($this->Auth->user('role'));
        $userId = (int) $this->Auth->user('id');
        if ($isAdmin) {
            $equipment = $this->Equipment->find('all');
        } else {
            $equipment = $this->Equipment->findAllByUserId($userId);
        }

        $this->Equipment->recursive = 0;
        $this->set([
            'equipment' => $equipment,
            'isAdmin' => $isAdmin,
        ]);
    }

    /**
     * view method
     *
     * @param string $id
     * @return void
     * @throws NotFoundException
     */
    public function view(string $id = null)
    {
        $isAdmin = User::isAdmin($this->Auth->user('role'));
        $userId = (int) $this->Auth->user('id');
        if ($isAdmin) {
            $equipment = $this->Equipment->find('first', ['conditions' => ['Equipment.' . $this->Equipment->primaryKey => $id]]);
        } else {
            $equipment = $this->Equipment->findByIdAndUserId($id, $userId);
        }

        if ($equipment === []) {
            throw new NotFoundException(__('Invalid equipment'));
        }

        $this->set([
            'isAdmin' => $isAdmin,
            'equipment' => $equipment,
        ]);
    }

    /**
     * add method
     *
     * @return void
     */
    public function add()
    {
        if ($this->request->is('post')) {
            $this->Equipment->create();
            if ($this->Equipment->save($this->request->data)) {
                $this->Flash->success(__('The equipment has been saved.'));
                $this->redirect(['action' => 'index']);
            } else {
                $this->Flash->error(__('The equipment could not be saved. Please, try again.'));
            }
        }
        $photographers = $this->Equipment->User->findPhotographers();
        $usersDataForSelect = [];
        foreach ($photographers as $photographer) {
            $usersDataForSelect[$photographer['User']['id']] = $photographer['User']['username'];
        }
        $this->set([
            'users' => $usersDataForSelect,
        ]);
    }

    /**
     * edit method
     *
     * @param string $id
     * @return void
     * @throws NotFoundException
     */
    public function edit($id = null)
    {
        if (!$this->Equipment->exists($id)) {
            throw new NotFoundException(__('Invalid equipment'));
        }
        if ($this->request->is(['post', 'put'])) {
            if ($this->Equipment->save($this->request->data)) {
                $this->Flash->success(__('The equipment has been saved.'));
                $this->redirect(['action' => 'index']);
            } else {
                $this->Flash->error(__('The equipment could not be saved. Please, try again.'));
            }
        } else {
            $options = ['conditions' => ['Equipment.' . $this->Equipment->primaryKey => $id]];
            $this->request->data = $this->Equipment->find('first', $options);
        }
        $users = $this->Equipment->User->find('list');
        $this->set([
            'users' => $users,
        ]);
    }

    /**
     * delete method
     *
     * @param string $id
     * @return void
     * @throws NotFoundException
     */
    public function delete($id = null)
    {
        $this->Equipment->id = $id;
        if (!$this->Equipment->exists()) {
            throw new NotFoundException(__('Invalid equipment'));
        }
        $this->request->allowMethod('post', 'delete');
        if ($this->Equipment->delete()) {
            $this->Flash->success(__('The equipment has been deleted.'));
        } else {
            $this->Flash->error(__('The equipment could not be deleted. Please, try again.'));
        }
        $this->redirect(['action' => 'index']);
    }

    public function isAuthorized($user)
    {
        if (in_array($this->action, ['index', 'view'])) {
            return true;
        }

        return parent::isAuthorized($user);
    }
}
