<?php
declare(strict_types=1);

namespace App\Model\Table;

use ArrayObject;
use Cake\Event\EventInterface;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Enquiries Model
 */
class EnquiriesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('enquiries');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->inList('kind', ['contact', 'quick'], 'Invalid enquiry type.')
            ->requirePresence('name', 'create')
            ->notEmptyString('name', 'Please enter your name.')
            ->minLength('name', 2, 'Please enter your full name.')
            ->maxLength('name', 280)
            ->requirePresence('phone', 'create')
            ->notEmptyString('phone', 'Please enter your phone number.')
            ->maxLength('phone', 20)
            ->regex('phone', '/^\+?[0-9]{10,15}$/D', 'Please enter a valid 10 to 15 digit phone number.')
            ->add('phone', 'notFakePhone', [
                'rule' => function ($value): bool {
                    $digits = ltrim((string)$value, '+');
                    // Reject all-identical digits (e.g. 0000000000, 9999999999) or trivial sequences
                    if (preg_match('/^(\d)\1+$/', $digits)) {
                        return false;
                    }
                    if (str_contains('01234567890123456789', $digits) || str_contains('98765432109876543210', $digits)) {
                        return false;
                    }

                    return true;
                },
                'message' => 'Please enter a real phone number.',
            ])
            ->requirePresence('email', 'create')
            ->notEmptyString('email', 'Please enter your email address.')
            ->maxLength('email', 120)
            ->email('email', false, 'Please enter a valid email address.')
            ->allowEmptyString('store')
            ->maxLength('store', 160)
            ->allowEmptyString('interest')
            ->maxLength('interest', 160)
            ->requirePresence('message', 'create')
            ->notEmptyString('message', 'Please enter your message (at least 10 characters).')
            ->minLength('message', 10, 'Please enter a message of at least 10 characters.')
            ->maxLength('message', 2000)
            ->inList('status', ['new', 'contacted', 'closed']);

        return $validator;
    }

    /**
     * Exclude soft-deleted enquiries unless ['withDeleted' => true] is passed.
     */
    public function beforeFind(EventInterface $event, SelectQuery $query, ArrayObject $options, bool $primary): void
    {
        if (empty($options['withDeleted'])) {
            $query->where([$this->aliasField('deleted') . ' IS' => null]);
        }
    }
}
