<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * AdminUser Entity
 *
 * @property int $id
 * @property string $username
 * @property string $password
 * @property string $name
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 */
class AdminUser extends Entity
{
    protected array $_accessible = [
        'username' => true,
        'password' => true,
        'name' => true,
        'created' => true,
        'modified' => true,
    ];

    protected array $_hidden = [
        'password',
    ];
}
