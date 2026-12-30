<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Product Entity
 *
 * @property int $id
 * @property int $category_id
 * @property string $name
 * @property string|null $description
 * @property string $image
 * @property bool $is_featured
 * @property int $sort_order
 * @property bool $is_active
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 * @property \Cake\I18n\DateTime|null $deleted
 *
 * @property \App\Model\Entity\Category $category
 */
class Product extends Entity
{
    protected array $_accessible = [
        'category_id' => true,
        'name' => true,
        'description' => true,
        'image' => true,
        'is_featured' => true,
        'sort_order' => true,
        'is_active' => true,
        'created' => true,
        'modified' => true,
        'deleted' => true,
        'category' => true,
    ];
}
