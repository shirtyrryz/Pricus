<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * SalesOrder Entity
 *
 * @property int $id
 * @property int $dealer_id
 * @property int $customer_id
 * @property int $employee_id
 * @property \Cake\I18n\FrozenDate $order_date
 * @property int $total_amount
 * @property string $status
 *
 * @property \App\Model\Entity\Dealer $dealer
 * @property \App\Model\Entity\Customer $customer
 * @property \App\Model\Entity\Employee $employee
 * @property \App\Model\Entity\Invoice[] $invoices
 * @property \App\Model\Entity\SalesOrderDetail[] $sales_order_details
 * @property \App\Model\Entity\SalesReturn[] $sales_returns
 */
class SalesOrder extends Entity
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
        'customer_id' => true,
        'employee_id' => true,
        'order_date' => true,
        'total_amount' => true,
        'status' => true,
        'dealer' => true,
        'customer' => true,
        'employee' => true,
        'invoices' => true,
        'sales_order_details' => true,
        'sales_returns' => true,
    ];
}
