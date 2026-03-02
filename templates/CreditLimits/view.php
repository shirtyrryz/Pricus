<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\CreditLimit $creditLimit
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Credit Limit'), ['action' => 'edit', $creditLimit->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Credit Limit'), ['action' => 'delete', $creditLimit->id], ['confirm' => __('Are you sure you want to delete # {0}?', $creditLimit->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Credit Limits'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Credit Limit'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="creditLimits view content">
            <h3><?= h($creditLimit->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Dealer') ?></th>
                    <td><?= $creditLimit->has('dealer') ? $this->Html->link($creditLimit->dealer->dealer_name, ['controller' => 'Dealers', 'action' => 'view', $creditLimit->dealer->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($creditLimit->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Limit Amount') ?></th>
                    <td><?= $this->Number->format($creditLimit->limit_amount) ?></td>
                </tr>
                <tr>
                    <th><?= __('Effective Date') ?></th>
                    <td><?= h($creditLimit->effective_date) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
