<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\SalesReturn> $salesReturns
 */
?>
<div class="salesReturns index content">
    <?= $this->Html->link(__('New Sales Return'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Sales Returns') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('sales_order_id') ?></th>
                    <th><?= $this->Paginator->sort('return_date') ?></th>
                    <th><?= $this->Paginator->sort('refund_amount') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($salesReturns as $salesReturn): ?>
                <tr>
                    <td><?= $this->Number->format($salesReturn->id) ?></td>
                    <td><?= $salesReturn->has('sales_order') ? $this->Html->link($salesReturn->sales_order->status, ['controller' => 'SalesOrders', 'action' => 'view', $salesReturn->sales_order->id]) : '' ?></td>
                    <td><?= h($salesReturn->return_date) ?></td>
                    <td><?= $this->Number->format($salesReturn->refund_amount) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $salesReturn->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $salesReturn->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $salesReturn->id], ['confirm' => __('Are you sure you want to delete # {0}?', $salesReturn->id)]) ?>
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
