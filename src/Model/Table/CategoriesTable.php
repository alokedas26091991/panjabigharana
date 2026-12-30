<?php
declare(strict_types=1);

namespace App\Model\Table;

use ArrayObject;
use Cake\Event\EventInterface;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Categories Model
 *
 * @property \App\Model\Table\ProductsTable&\Cake\ORM\Association\HasMany $Products
 */
class CategoriesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('categories');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Products', [
            'foreignKey' => 'category_id',
            'dependent' => true,
            'cascadeCallbacks' => true,
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('name')
            ->maxLength('name', 120)
            ->requirePresence('name', 'create')
            ->notEmptyString('name', 'Category name is required.');

        $validator
            ->scalar('slug')
            ->maxLength('slug', 120)
            ->requirePresence('slug', 'create')
            ->notEmptyString('slug', 'Slug is required.')
            ->regex('slug', '/^[a-z0-9-]+$/', 'Slug may only contain lowercase letters, numbers, and hyphens.');

        $validator
            ->scalar('bangla_name')
            ->maxLength('bangla_name', 120)
            ->allowEmptyString('bangla_name');

        $validator
            ->scalar('banner')
            ->maxLength('banner', 255)
            ->allowEmptyString('banner');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->integer('sort_order')
            ->notEmptyString('sort_order');

        $validator
            ->boolean('is_active')
            ->notEmptyString('is_active');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['slug'], 'This slug is already in use.'));

        return $rules;
    }

    /**
     * Exclude soft-deleted categories unless ['withDeleted' => true] is passed.
     */
    public function beforeFind(EventInterface $event, SelectQuery $query, ArrayObject $options, bool $primary): void
    {
        if (empty($options['withDeleted'])) {
            $query->where([$this->aliasField('deleted') . ' IS' => null]);
        }
    }
}
