<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\SalesOrderDetail> $salesOrderDetails
 */
?>
<div class="salesOrderDetails index content">
    <?= $this->Html->link(__('New Sales Order Detail'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Sales Order Details') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('sales_order_id') ?></th>
                    <th><?= $this->Paginator->sort('vehicle_id') ?></th>
                    <th><?= $this->Paginator->sort('price') ?></th>
                    <th><?= $this->Paginator->sort('discount') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($salesOrderDetails as $salesOrderDetail): ?>
                <tr>
                    <td><?= $this->Number->format($salesOrderDetail->id) ?></td>
                    <td><?= $salesOrderDetail->has('sales_order') ? $this->Html->link($salesOrderDetail->sales_order->status, ['controller' => 'SalesOrders', 'action' => 'view', $salesOrderDetail->sales_order->id]) : '' ?></td>
                    <td><?= $salesOrderDetail->has('vehicle') ? $this->Html->link($salesOrderDetail->vehicle->vin_number, ['controller' => 'Vehicles', 'action' => 'view', $salesOrderDetail->vehicle->id]) : '' ?></td>
                    <td><?= $this->Number->format($salesOrderDetail->price) ?></td>
                    <td><?= $this->Number->format($salesOrderDetail->discount) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $salesOrderDetail->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $salesOrderDetail->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $salesOrderDetail->id], ['confirm' => __('Are you sure you want to delete # {0}?', $salesOrderDetail->id)]) ?>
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
