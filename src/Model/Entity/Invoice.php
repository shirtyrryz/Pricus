<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Invoice Entity
 *
 * @property int $id
 * @property int $sales_order_id
 * @property \Cake\I18n\FrozenDate $invoice_date
 * @property \Cake\I18n\FrozenDate $due_date
 * @property int $amount_due
 *
 * @property \App\Model\Entity\SalesOrder $sales_order
 * @property \App\Model\Entity\Payment[] $payments
 */
class Invoice extends Entity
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
        'invoice_date' => true,
        'due_date' => true,
        'amount_due' => true,
        'sales_order' => true,
        'payments' => true,
    ];
}
