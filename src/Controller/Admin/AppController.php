<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use Cake\Controller\Controller;
use Cake\Event\EventInterface;

/**
 * Base controller for the Admin Panel.
 */
class AppController extends Controller
{
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Flash');
        $this->viewBuilder()->setLayout('admin');
    }

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $controller = $this->request->getParam('controller');
        $action = $this->request->getParam('action');
        if ($controller === 'Auth' && in_array($action, ['login', 'logout'], true)) {
            return;
        }

        $adminUser = $this->request->getSession()->read('AdminUser');
        if (!$adminUser) {
            $this->Flash->error('Please sign in to access the admin panel.');
            $event->setResult($this->redirect(['prefix' => 'Admin', 'controller' => 'Auth', 'action' => 'login']));

            return;
        }

        $this->set('adminUser', $adminUser);
    }
}
