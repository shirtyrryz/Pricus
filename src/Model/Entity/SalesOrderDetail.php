<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * SalesOrderDetail Entity
 *
 * @property int $id
 * @property int $sales_order_id
 * @property int $vehicle_id
 * @property int $price
 * @property int $discount
 *
 * @property \App\Model\Entity\SalesOrder $sales_order
 * @property \App\Model\Entity\Vehicle $vehicle
 */
class SalesOrderDetail extends Entity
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
        'sales_order_id' => true,
        'vehicle_id' => true,
        'price' => true,
        'discount' => true,
        'sales_order' => true,
        'vehicle' => true,
    ];
}
