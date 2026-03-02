<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * CreditLimit Entity
 *
 * @property int $id
 * @property int $dealer_id
 * @property int $limit_amount
 * @property \Cake\I18n\FrozenDate $effective_date
 *
 * @property \App\Model\Entity\Dealer $dealer
 */
class CreditLimit extends Entity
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
        'limit_amount' => true,
        'effective_date' => true,
        'dealer' => true,
    ];
}
