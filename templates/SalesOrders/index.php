<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\SalesOrder> $salesOrders
 */
?>
<div class="salesOrders index content">
    <?= $this->Html->link(__('New Sales Order'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Sales Orders') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('dealer_id') ?></th>
                    <th><?= $this->Paginator->sort('customer_id') ?></th>
                    <th><?= $this->Paginator->sort('employee_id') ?></th>
                    <th><?= $this->Paginator->sort('order_date') ?></th>
                    <th><?= $this->Paginator->sort('total_amount') ?></th>
                    <th><?= $this->Paginator->sort('status') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($salesOrders as $salesOrder): ?>
                <tr>
                    <td><?= $this->Number->format($salesOrder->id) ?></td>
                    <td><?= $salesOrder->has('dealer') ? $this->Html->link($salesOrder->dealer->dealer_name, ['controller' => 'Dealers', 'action' => 'view', $salesOrder->dealer->id]) : '' ?></td>
                    <td><?= $salesOrder->has('customer') ? $this->Html->link($salesOrder->customer->name, ['controller' => 'Customers', 'action' => 'view', $salesOrder->customer->id]) : '' ?></td>
                    <td><?= $salesOrder->has('employee') ? $this->Html->link($salesOrder->employee->name, ['controller' => 'Employees', 'action' => 'view', $salesOrder->employee->id]) : '' ?></td>
                    <td><?= h($salesOrder->order_date) ?></td>
                    <td><?= $this->Number->format($salesOrder->total_amount) ?></td>
                    <td><?= h($salesOrder->status) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $salesOrder->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $salesOrder->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $salesOrder->id], ['confirm' => __('Are you sure you want to delete # {0}?', $salesOrder->id)]) ?>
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
