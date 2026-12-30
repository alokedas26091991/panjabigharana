<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Enquiry Entity
 *
 * @property int $id
 * @property string $kind
 * @property string $name
 * @property string $phone
 * @property string|null $email
 * @property string|null $store
 * @property string|null $interest
 * @property string|null $message
 * @property string|null $ip_address
 * @property string $status
 * @property bool $email_sent
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 * @property \Cake\I18n\DateTime|null $deleted
 */
class Enquiry extends Entity
{
    protected array $_accessible = [
        'kind' => true,
        'name' => true,
        'phone' => true,
        'email' => true,
        'store' => true,
        'interest' => true,
        'message' => true,
        'ip_address' => true,
        'status' => true,
        'email_sent' => true,
        'created' => true,
        'modified' => true,
        'deleted' => true,
    ];
}
