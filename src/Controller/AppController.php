<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\CatalogRepository;
use Cake\Controller\Controller;
use Cake\Event\EventInterface;

/**
 * Application Controller
 */
class AppController extends Controller
{
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Flash');
    }

    /**
     * Populate shared navigation and footer data before rendering views.
     *
     * @param \Cake\Event\EventInterface $event The beforeRender event.
     * @return void
     */
    public function beforeRender(EventInterface $event)
    {
        parent::beforeRender($event);

        if ($this->request->getParam('prefix') === 'Admin') {
            return;
        }

        $categoriesTable = $this->fetchTable('Categories');
        $categories = $categoriesTable->find()
            ->where(['Categories.is_active' => true])
            ->orderBy(['Categories.sort_order' => 'ASC', 'Categories.id' => 'ASC'])
            ->all();

        $collections = [];
        foreach ($categories as $cat) {
            $collections[$cat->slug] = [
                'id' => $cat->id,
                'slug' => $cat->slug,
                'title' => $cat->name,
                'bangla' => (string)$cat->bangla_name,
                'banner' => (string)$cat->banner,
            ];
        }

        $this->set([
            'collections' => $collections,
            'storeLinks' => CatalogRepository::getStoreLinks(),
        ]);
    }
}
