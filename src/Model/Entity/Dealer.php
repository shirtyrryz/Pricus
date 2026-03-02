<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Dealer Entity
 *
 * @property int $id
 * @property int $group_id
 * @property string $dealer_name
 * @property string|null $address
 * @property string $city
 *
 * @property \App\Model\Entity\DealerGroup $dealer_group
 * @property \App\Model\Entity\CreditLimit[] $credit_limits
 * @property \App\Model\Entity\Employee[] $employees
 * @property \App\Model\Entity\SalesOrder[] $sales_orders
 * @property \App\Model\Entity\Vehicle[] $vehicles
 */
class Dealer extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected $_accessible = [
        'group_id' => true,
        'dealer_name' => true,
        'address' => true,
        'city' => true,
        'dealer_group' => true,
        'credit_limits' => true,
        'employees' => true,
        'sales_orders' => true,
        'vehicles' => true,
    ];
}
