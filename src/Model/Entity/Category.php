<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Category Entity
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $bangla_name
 * @property string|null $banner
 * @property string|null $description
 * @property int $sort_order
 * @property bool $is_active
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 * @property \Cake\I18n\DateTime|null $deleted
 *
 * @property \App\Model\Entity\Product[] $products
 */
class Category extends Entity
{
    protected array $_accessible = [
        'name' => true,
        'slug' => true,
        'bangla_name' => true,
        'banner' => true,
        'description' => true,
        'sort_order' => true,
        'is_active' => true,
        'created' => true,
        'modified' => true,
        'deleted' => true,
        'products' => true,
    ];
}
