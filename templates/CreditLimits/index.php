<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\CreditLimit> $creditLimits
 */
?>
<div class="creditLimits index content">
    <?= $this->Html->link(__('New Credit Limit'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Credit Limits') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('dealer_id') ?></th>
                    <th><?= $this->Paginator->sort('limit_amount') ?></th>
                    <th><?= $this->Paginator->sort('effective_date') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($creditLimits as $creditLimit): ?>
                <tr>
                    <td><?= $this->Number->format($creditLimit->id) ?></td>
                    <td><?= $creditLimit->has('dealer') ? $this->Html->link($creditLimit->dealer->dealer_name, ['controller' => 'Dealers', 'action' => 'view', $creditLimit->dealer->id]) : '' ?></td>
                    <td><?= $this->Number->format($creditLimit->limit_amount) ?></td>
                    <td><?= h($creditLimit->effective_date) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $creditLimit->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $creditLimit->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $creditLimit->id], ['confirm' => __('Are you sure you want to delete # {0}?', $creditLimit->id)]) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>
