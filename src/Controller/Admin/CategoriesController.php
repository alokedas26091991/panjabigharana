<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use Cake\Http\Response;
use Cake\I18n\DateTime;
use Cake\Utility\Text;
use Psr\Http\Message\UploadedFileInterface;

/**
 * Admin Categories CRUD controller.
 */
class CategoriesController extends AppController
{
    public function index(): void
    {
        $categoriesTable = $this->fetchTable('Categories');
        $showTrashed = $this->request->getQuery('trashed') === '1';

        $query = $categoriesTable->find('all', ['withDeleted' => $showTrashed])
            ->contain(['Products'])
            ->orderBy(['Categories.sort_order' => 'ASC', 'Categories.id' => 'ASC']);

        if ($showTrashed) {
            $query->where(['Categories.deleted IS NOT' => null]);
        }

        $categories = $query->all();
        $trashedCount = $categoriesTable->find('all', ['withDeleted' => true])
            ->where(['Categories.deleted IS NOT' => null])
            ->count();

        $this->set(compact('categories', 'showTrashed', 'trashedCount'));
    }

    public function add(): ?Response
    {
        $categoriesTable = $this->fetchTable('Categories');
        $category = $categoriesTable->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            if (empty($data['slug']) && !empty($data['name'])) {
                $data['slug'] = strtolower(Text::slug((string)$data['name']));
            }

            $bannerUpload = $this->handleBannerUpload($this->request->getUploadedFile('banner_file'));
            if ($bannerUpload === false) {
                $this->set(compact('category'));

                return null;
            }
            if ($bannerUpload !== null) {
                $data['banner'] = $bannerUpload;
            }

            $category = $categoriesTable->patchEntity($category, $data);
            if ($categoriesTable->save($category)) {
                $this->Flash->success('Category "' . $category->name . '" has been created.');

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Could not save the category. Please check the errors below.');
        }

        $this->set(compact('category'));

        return null;
    }

    public function edit(int $id): ?Response
    {
        $categoriesTable = $this->fetchTable('Categories');
        $category = $categoriesTable->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            if (empty($data['slug']) && !empty($data['name'])) {
                $data['slug'] = strtolower(Text::slug((string)$data['name']));
            }

            $bannerUpload = $this->handleBannerUpload($this->request->getUploadedFile('banner_file'));
            if ($bannerUpload === false) {
                $this->set(compact('category'));

                return null;
            }
            if ($bannerUpload !== null) {
                $this->deleteLocalUpload((string)$category->banner);
                $data['banner'] = $bannerUpload;
            }

            $category = $categoriesTable->patchEntity($category, $data);
            if ($categoriesTable->save($category)) {
                $this->Flash->success('Category "' . $category->name . '" has been updated.');

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Could not update the category. Please check the errors below.');
        }

        $this->set(compact('category'));

        return null;
    }

    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $categoriesTable = $this->fetchTable('Categories');
        $productsTable = $this->fetchTable('Products');
        $category = $categoriesTable->get($id);

        $now = DateTime::now();
        $category->deleted = $now;

        if ($categoriesTable->save($category)) {
            $productsTable->updateAll(
                ['deleted' => $now],
                ['category_id' => $id, 'deleted IS' => null]
            );
            $this->Flash->success('Category "' . $category->name . '" moved to Trash.');
        } else {
            $this->Flash->error('Could not delete the category.');
        }

        return $this->redirect(['action' => 'index']);
    }

    public function restore(int $id): Response
    {
        $this->request->allowMethod(['post']);
        $categoriesTable = $this->fetchTable('Categories');
        $productsTable = $this->fetchTable('Products');
        $category = $categoriesTable->find('all', ['withDeleted' => true])
            ->where(['Categories.id' => $id])
            ->firstOrFail();

        $category->deleted = null;
        if ($categoriesTable->save($category)) {
            $productsTable->updateAll(
                ['deleted' => null],
                ['category_id' => $id, 'deleted IS NOT' => null]
            );
            $this->Flash->success('Category "' . $category->name . '" has been restored.');
        } else {
            $this->Flash->error('Could not restore the category.');
        }

        return $this->redirect(['action' => 'index', '?' => ['trashed' => '1']]);
    }

    /**
     * Save an uploaded banner image into webroot/uploads/banners/.
     *
     * @param \Psr\Http\Message\UploadedFileInterface|null $file Uploaded file.
     * @return string|false|null Relative path, false on validation error, or null if no file uploaded.
     */
    private function handleBannerUpload(?UploadedFileInterface $file): string|false|null
    {
        if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($file->getError() !== UPLOAD_ERR_OK) {
            $this->Flash->error('Banner upload failed. Please try again.');

            return false;
        }
        if ($file->getSize() > 5 * 1024 * 1024) {
            $this->Flash->error('Banner image must be smaller than 5 MB.');

            return false;
        }

        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = (string)$file->getClientMediaType();
        if (!isset($allowed[$mime])) {
            $this->Flash->error('Banner image must be JPG, PNG, or WEBP.');

            return false;
        }

        $dir = WWW_ROOT . 'uploads' . DS . 'banners';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $filename = 'banner-' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
        $file->moveTo($dir . DS . $filename);

        return 'uploads/banners/' . $filename;
    }

    private function deleteLocalUpload(string $relativePath): void
    {
        if (!str_starts_with($relativePath, 'uploads/')) {
            return;
        }
        $fullPath = WWW_ROOT . str_replace('/', DS, $relativePath);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
