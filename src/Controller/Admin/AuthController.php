<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use Cake\Http\Response;

/**
 * Admin authentication controller.
 */
class AuthController extends AppController
{
    public function login(): ?Response
    {
        if ($this->request->getSession()->read('AdminUser')) {
            return $this->redirect(['prefix' => 'Admin', 'controller' => 'Dashboard', 'action' => 'index']);
        }

        $this->viewBuilder()->setLayout('admin_auth');

        if ($this->request->is('post')) {
            $username = trim((string)$this->request->getData('username'));
            $password = (string)$this->request->getData('password');

            $adminUsers = $this->fetchTable('AdminUsers');
            $user = $adminUsers->find()->where(['username' => $username])->first();

            if ($user && password_verify($password, $user->password)) {
                $this->request->getSession()->write('AdminUser', [
                    'id' => $user->id,
                    'username' => $user->username,
                    'name' => $user->name,
                ]);
                $this->Flash->success('Welcome back, ' . $user->name . '.');

                return $this->redirect(['prefix' => 'Admin', 'controller' => 'Dashboard', 'action' => 'index']);
            }

            $this->Flash->error('Invalid username or password.');
        }

        return null;
    }

    public function logout(): Response
    {
        $this->request->getSession()->delete('AdminUser');
        $this->Flash->success('You have been signed out.');

        return $this->redirect(['prefix' => 'Admin', 'controller' => 'Auth', 'action' => 'login']);
    }

    /**
     * Allow the signed-in admin to update display name, username, and password.
     *
     * @return \Cake\Http\Response|null
     */
    public function account(): ?Response
    {
        $sessionUser = $this->request->getSession()->read('AdminUser');
        $adminUsers = $this->fetchTable('AdminUsers');
        $user = $adminUsers->get((int)$sessionUser['id']);

        if ($this->request->is(['post', 'put', 'patch'])) {
            $name = trim((string)$this->request->getData('name'));
            $username = trim((string)$this->request->getData('username'));
            $currentPassword = (string)$this->request->getData('current_password');
            $newPassword = (string)$this->request->getData('new_password');
            $confirmPassword = (string)$this->request->getData('confirm_password');

            if (!password_verify($currentPassword, $user->password)) {
                $this->Flash->error('Current password is incorrect.');
                $this->set(compact('user'));

                return null;
            }

            $patch = [
                'name' => $name,
                'username' => $username,
            ];

            if ($newPassword !== '' || $confirmPassword !== '') {
                if (strlen($newPassword) < 6) {
                    $this->Flash->error('New password must be at least 6 characters.');
                    $this->set(compact('user'));

                    return null;
                }
                if ($newPassword !== $confirmPassword) {
                    $this->Flash->error('New password and confirmation do not match.');
                    $this->set(compact('user'));

                    return null;
                }
                $patch['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
            }

            $user = $adminUsers->patchEntity($user, $patch);
            if ($adminUsers->save($user)) {
                $this->request->getSession()->write('AdminUser', [
                    'id' => $user->id,
                    'username' => $user->username,
                    'name' => $user->name,
                ]);
                $this->Flash->success('Account settings updated successfully.');

                return $this->redirect(['action' => 'account']);
            }

            $this->Flash->error('Could not update account settings. Please check the errors below.');
        }

        $this->set(compact('user'));

        return null;
    }
}
