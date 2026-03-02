<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Vehicle Entity
 *
 * @property int $id
 * @property int $dealer_id
 * @property int $model_id
 * @property string $vin_number
 * @property string $color
 * @property string $status
 *
 * @property \App\Model\Entity\Dealer $dealer
 * @property \App\Model\Entity\VehicleModel $vehicle_model
 * @property \App\Model\Entity\SalesOrderDetail[] $sales_order_details
 */
class Vehicle extends Entity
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
        'dealer_id' => true,
        'model_id' => true,
        'vin_number' => true,
        'color' => true,
        'status' => true,
        'dealer' => true,
        'vehicle_model' => true,
        'sales_order_details' => true,
    ];
}
