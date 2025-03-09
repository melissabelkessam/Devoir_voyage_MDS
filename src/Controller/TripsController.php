<?php
<?php
// src/Controller/UsersController.php
namespace App\Controller;

use App\Controller\AppController;
use Cake\Event\EventInterface;
use Cake\Http\Response;

class UsersController extends AppController
{
    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);
        $this->Auth->allow(['register', 'login']);
    }

    public function register()
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('Registration successful.')); 
                return $this->redirect(['action' => 'login']);
            }
            $this->Flash->error(__('Unable to register user.'));
        }
        $this->set(compact('user'));
    }

    public function login()
    {
        if ($this->request->is('post')) {
            $user = $this->Auth->identify();
            if ($user) {
                $this->Auth->setUser($user);
                return $this->redirect(['controller' => 'Trips', 'action' => 'index']);
            }
            $this->Flash->error(__('Invalid username or password.'));
        }
    }

    public function logout(): Response
    {
        return $this->redirect($this->Auth->logout());
    }
}

// src/Controller/TripsController.php
namespace App\Controller;

use App\Controller\AppController;

class TripsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Auth');
    }

    public function index()
    {
        $userId = $this->Auth->user('id');
        $trips = $this->Trips->find('all')->where(['user_id' => $userId])->contain(['Cities']);
        $this->set(compact('trips'));
    }

    public function add()
    {
        $trip = $this->Trips->newEmptyEntity();
        if ($this->request->is('post')) {
            $trip = $this->Trips->patchEntity($trip, $this->request->getData());
            $trip->user_id = $this->Auth->user('id');
            if ($this->Trips->save($trip)) {
                $this->Flash->success(__('Trip planned successfully.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Unable to plan trip.'));
        }
        $this->set(compact('trip'));
    }
}
