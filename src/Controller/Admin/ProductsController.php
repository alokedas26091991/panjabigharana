<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use Cake\Http\Response;
use Cake\I18n\DateTime;
use Psr\Http\Message\UploadedFileInterface;

/**
 * Admin Products CRUD controller with image upload support.
 */
class ProductsController extends AppController
{
    public function index(): void
    {
        $categoriesTable = $this->fetchTable('Categories');
        $productsTable = $this->fetchTable('Products');

        $categoryFilter = $this->request->getQuery('category_id');
        $search = trim((string)$this->request->getQuery('q', ''));
        $showTrashed = $this->request->getQuery('trashed') === '1';

        $query = $productsTable->find('all', ['withDeleted' => $showTrashed])
            ->contain(['Categories' => fn($q) => $q->applyOptions(['withDeleted' => true])])
            ->orderBy([
                'Categories.sort_order' => 'ASC',
                'Products.sort_order' => 'ASC',
                'Products.id' => 'DESC',
            ]);

        if ($showTrashed) {
            $query->where(['Products.deleted IS NOT' => null]);
        }
        if ($categoryFilter !== null && $categoryFilter !== '') {
            $query->where(['Products.category_id' => (int)$categoryFilter]);
        }
        if ($search !== '') {
            $query->where([
                'OR' => [
                    'Products.name LIKE' => '%' . $search . '%',
                    'Products.description LIKE' => '%' . $search . '%',
                ],
            ]);
        }

        $products = $this->paginate($query, [
            'limit' => 20,
            'maxLimit' => 100,
        ]);
        $categories = $categoriesTable->find('list')
            ->orderBy(['Categories.sort_order' => 'ASC', 'Categories.id' => 'ASC'])
            ->toArray();
        $trashedCount = $productsTable->find('all', ['withDeleted' => true])
            ->where(['Products.deleted IS NOT' => null])
            ->count();

        $this->set(compact('products', 'categories', 'categoryFilter', 'search', 'showTrashed', 'trashedCount'));
    }

    public function add(): ?Response
    {
        $productsTable = $this->fetchTable('Products');
        $categoriesTable = $this->fetchTable('Categories');

        $product = $productsTable->newEmptyEntity();
        $categories = $categoriesTable->find('list')
            ->orderBy(['Categories.sort_order' => 'ASC', 'Categories.id' => 'ASC'])
            ->toArray();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $uploadedPath = $this->handleImageUpload($this->request->getUploadedFile('image_file'));

            if ($uploadedPath === false) {
                $this->set(compact('product', 'categories'));

                return null;
            }
            if ($uploadedPath !== null) {
                $data['image'] = $uploadedPath;
            }

            $product = $productsTable->patchEntity($product, $data);
            if ($productsTable->save($product)) {
                $this->Flash->success('Product "' . $product->name . '" has been added.');

                return $this->redirect(['action' => 'index', '?' => ['category_id' => $product->category_id]]);
            }
            if ($uploadedPath !== null) {
                $this->deleteLocalUpload($uploadedPath);
            }
            $this->Flash->error('Could not save the product. Please check the errors below.');
        }

        $this->set(compact('product', 'categories'));

        return null;
    }

    public function edit(int $id): ?Response
    {
        $productsTable = $this->fetchTable('Products');
        $categoriesTable = $this->fetchTable('Categories');

        $product = $productsTable->get($id);
        $categories = $categoriesTable->find('list')
            ->orderBy(['Categories.sort_order' => 'ASC', 'Categories.id' => 'ASC'])
            ->toArray();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            $oldImage = (string)$product->image;
            $uploadedPath = $this->handleImageUpload($this->request->getUploadedFile('image_file'));

            if ($uploadedPath === false) {
                $this->set(compact('product', 'categories'));

                return null;
            }
            if ($uploadedPath !== null) {
                $data['image'] = $uploadedPath;
            }

            $product = $productsTable->patchEntity($product, $data);
            if ($productsTable->save($product)) {
                if ($uploadedPath !== null && $oldImage !== $uploadedPath) {
                    $this->deleteLocalUpload($oldImage);
                }
                $this->Flash->success('Product "' . $product->name . '" has been updated.');

                return $this->redirect(['action' => 'index', '?' => ['category_id' => $product->category_id]]);
            }
            if ($uploadedPath !== null) {
                $this->deleteLocalUpload($uploadedPath);
            }
            $this->Flash->error('Could not update the product. Please check the errors below.');
        }

        $this->set(compact('product', 'categories'));

        return null;
    }

    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $productsTable = $this->fetchTable('Products');
        $product = $productsTable->get($id);
        $product->deleted = DateTime::now();

        if ($productsTable->save($product)) {
            $this->Flash->success('Product "' . $product->name . '" moved to Trash.');
        } else {
            $this->Flash->error('Could not delete the product.');
        }

        return $this->redirect(['action' => 'index']);
    }

    public function restore(int $id): Response
    {
        $this->request->allowMethod(['post']);
        $productsTable = $this->fetchTable('Products');
        $product = $productsTable->find('all', ['withDeleted' => true])
            ->where(['Products.id' => $id])
            ->firstOrFail();

        $product->deleted = null;
        if ($productsTable->save($product)) {
            $this->Flash->success('Product "' . $product->name . '" has been restored.');
        } else {
            $this->Flash->error('Could not restore the product.');
        }

        return $this->redirect(['action' => 'index', '?' => ['trashed' => '1']]);
    }

    /**
     * Save an uploaded product image into webroot/uploads/products/.
     *
     * @param \Psr\Http\Message\UploadedFileInterface|null $file Uploaded file.
     * @return string|false|null Relative path, false on validation error, or null if no file uploaded.
     */
    private function handleImageUpload(?UploadedFileInterface $file): string|false|null
    {
        if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($file->getError() !== UPLOAD_ERR_OK) {
            $this->Flash->error('Image upload failed. Please try again.');

            return false;
        }
        if ($file->getSize() > 5 * 1024 * 1024) {
            $this->Flash->error('Product image must be smaller than 5 MB.');

            return false;
        }

        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = (string)$file->getClientMediaType();
        if (!isset($allowed[$mime])) {
            $this->Flash->error('Product image must be JPG, PNG, or WEBP.');

            return false;
        }

        $dir = WWW_ROOT . 'uploads' . DS . 'products';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $filename = 'prod-' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
        $file->moveTo($dir . DS . $filename);

        return 'uploads/products/' . $filename;
    }

    private function deleteLocalUpload(string $relativePath): void
    {
        if (!str_starts_with($relativePath, 'uploads/products/')) {
            return;
        }
        $fullPath = WWW_ROOT . str_replace('/', DS, $relativePath);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
