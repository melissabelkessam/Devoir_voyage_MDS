<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Trip extends Entity
{
    protected $_accessible = [
        'title' => true,
        'user_id' => true,
        'cities' => true,
    ];
}