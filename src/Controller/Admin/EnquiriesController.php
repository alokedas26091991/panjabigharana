<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use Cake\Http\Response;
use Cake\I18n\DateTime;

/**
 * Admin Enquiries management controller (paginated listing, status updates, soft delete/restore).
 */
class EnquiriesController extends AppController
{
    public function index(): void
    {
        $enquiriesTable = $this->fetchTable('Enquiries');
        $kindFilter = (string)$this->request->getQuery('kind', '');
        $statusFilter = (string)$this->request->getQuery('status', '');
        $search = trim((string)$this->request->getQuery('q', ''));
        $showTrashed = $this->request->getQuery('trashed') === '1';

        $query = $enquiriesTable->find('all', ['withDeleted' => $showTrashed])
            ->orderBy(['Enquiries.created' => 'DESC', 'Enquiries.id' => 'DESC']);

        if ($showTrashed) {
            $query->where(['Enquiries.deleted IS NOT' => null]);
        }
        if ($kindFilter !== '') {
            $query->where(['Enquiries.kind' => $kindFilter]);
        }
        if ($statusFilter !== '') {
            $query->where(['Enquiries.status' => $statusFilter]);
        }
        if ($search !== '') {
            $query->where([
                'OR' => [
                    'Enquiries.name LIKE' => '%' . $search . '%',
                    'Enquiries.phone LIKE' => '%' . $search . '%',
                    'Enquiries.email LIKE' => '%' . $search . '%',
                    'Enquiries.interest LIKE' => '%' . $search . '%',
                    'Enquiries.message LIKE' => '%' . $search . '%',
                ],
            ]);
        }

        $enquiries = $this->paginate($query, [
            'limit' => 20,
            'maxLimit' => 100,
        ]);

        $trashedCount = $enquiriesTable->find('all', ['withDeleted' => true])
            ->where(['Enquiries.deleted IS NOT' => null])
            ->count();

        $this->set(compact('enquiries', 'kindFilter', 'statusFilter', 'search', 'showTrashed', 'trashedCount'));
    }

    public function view(int $id): ?Response
    {
        $enquiriesTable = $this->fetchTable('Enquiries');
        $enquiry = $enquiriesTable->get($id);

        if ($this->request->is(['post', 'put', 'patch'])) {
            $status = (string)$this->request->getData('status');
            $enquiry = $enquiriesTable->patchEntity($enquiry, ['status' => $status]);
            if ($enquiriesTable->save($enquiry)) {
                $this->Flash->success('Enquiry status updated to "' . ucfirst($enquiry->status) . '".');

                return $this->redirect(['action' => 'view', $id]);
            }
            $this->Flash->error('Could not update enquiry status.');
        }

        $this->set(compact('enquiry'));

        return null;
    }

    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $enquiriesTable = $this->fetchTable('Enquiries');
        $enquiry = $enquiriesTable->get($id);
        $enquiry->deleted = DateTime::now();

        if ($enquiriesTable->save($enquiry)) {
            $this->Flash->success('Enquiry #' . $enquiry->id . ' moved to Trash.');
        } else {
            $this->Flash->error('Could not delete the enquiry.');
        }

        return $this->redirect(['action' => 'index']);
    }

    public function restore(int $id): Response
    {
        $this->request->allowMethod(['post']);
        $enquiriesTable = $this->fetchTable('Enquiries');
        $enquiry = $enquiriesTable->find('all', ['withDeleted' => true])
            ->where(['Enquiries.id' => $id])
            ->firstOrFail();

        $enquiry->deleted = null;
        if ($enquiriesTable->save($enquiry)) {
            $this->Flash->success('Enquiry #' . $enquiry->id . ' has been restored.');
        } else {
            $this->Flash->error('Could not restore the enquiry.');
        }

        return $this->redirect(['action' => 'index', '?' => ['trashed' => '1']]);
    }
}
