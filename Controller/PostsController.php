<?php

App::uses('AppController', 'Controller');
App::uses('User', 'Model');

/**
 * Posts Controller
 *
 * @property Post $Post
 * @property PaginatorComponent $Paginator
 */
class PostsController extends AppController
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
        $this->Post->recursive = 0;
        $this->set([
            'posts' => $isAdmin
                ? $this->Paginator->paginate()
                : $this->Paginator->paginate(['user_id' => $this->Auth->user('id')]),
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
    public function view($id = null)
    {
        $post = $this->getUsersPost($id);
        $this->set([
            'post' => $post,
            'isAdmin' => User::isAdmin($this->Auth->user('role')),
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
            $this->request->data['Post']['user_id'] = $this->Auth->user('id');
            $this->Post->create();
            if ($this->Post->save($this->request->data)) {
                $this->Flash->success(__('The post has been saved.'));
                $this->redirect(['action' => 'index']);
            } else {
                $this->Flash->error(__('The post could not be saved. Please, try again.'));
            }
        }
        $this->set([
            'isAdmin' => User::isAdmin($this->Auth->user('role')),
        ]);
    }

    /**
     * edit method
     *
     * @param string $id
     * @return void
     * @throws NotFoundException
     */
    public function edit(string $id = null)
    {
        $post = $this->getUsersPost($id);

        if ($this->request->is(['post', 'put'])) {
            $this->request->data['Post']['id'] = $id;
            $this->request->data['Post']['user_id'] = $this->Auth->user('id');
            if ($this->Post->save($this->request->data)) {
                $this->Flash->success(__('The post has been saved.'));
                $this->redirect(['action' => 'index']);
            } else {
                $this->Flash->error(__('The post could not be saved. Please, try again.'));
            }
        } else {
            $this->request->data = $post;
        }

        $this->set([
            'isAdmin' => User::isAdmin($this->Auth->user('role')),
        ]);
    }

    /**
     * delete method
     *
     * @param string $id
     * @return void
     * @throws NotFoundException
     */
    public function delete(string $id = null)
    {
        // to ensure that the post exists
        $this->getUsersPost($id);

        $this->Post->id = $id;
        $this->request->allowMethod('post', 'delete');
        if ($this->Post->delete()) {
            $this->Flash->success(__('The post has been deleted.'));
        } else {
            $this->Flash->error(__('The post could not be deleted. Please, try again.'));
        }
        $this->redirect(['action' => 'index']);
    }

    public function isAuthorized($user)
    {
        if (in_array($this->action, ['add', 'index', 'view'])) {
            return true;
        }

        // The owner of a post can edit and delete it
        if (in_array($this->action, ['edit', 'delete'])) {
            $postId = (int)$this->request->params['pass'][0];
            if ($this->Post->isOwnedBy($postId, $user['id'])) {
                return true;
            }
        }

        return parent::isAuthorized($user);
    }

    private function getUsersPost(string $postId): array
    {
        $isAdmin = User::isAdmin($this->Auth->user('role'));
        if ($isAdmin) {
            $options = ['conditions' => ['Post.' . $this->Post->primaryKey => $postId]];
        } else {
            $options = [
                'conditions' => [
                    'Post.' . $this->Post->primaryKey => $postId,
                    'Post.user_id' => $this->Auth->user('id'),
                ],
            ];
        }
        $post = $this->Post->find('first', $options);
        if ($post === []) {
            throw new NotFoundException(__('Invalid post'));
        }
        return $post;
    }
}
