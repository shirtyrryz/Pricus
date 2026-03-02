<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * SalesReturn Entity
 *
 * @property int $id
 * @property int $sales_order_id
 * @property \Cake\I18n\FrozenDate $return_date
 * @property int $refund_amount
 * @property string $reason
 *
 * @property \App\Model\Entity\SalesOrder $sales_order
 */
class SalesReturn extends Entity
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
        'return_date' => true,
        'refund_amount' => true,
        'reason' => true,
        'sales_order' => true,
    ];
}
