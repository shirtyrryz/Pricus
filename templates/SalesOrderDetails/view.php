<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\SalesOrderDetail $salesOrderDetail
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Sales Order Detail'), ['action' => 'edit', $salesOrderDetail->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Sales Order Detail'), ['action' => 'delete', $salesOrderDetail->id], ['confirm' => __('Are you sure you want to delete # {0}?', $salesOrderDetail->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Sales Order Details'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Sales Order Detail'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="salesOrderDetails view content">
            <h3><?= h($salesOrderDetail->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Sales Order') ?></th>
                    <td><?= $salesOrderDetail->has('sales_order') ? $this->Html->link($salesOrderDetail->sales_order->status, ['controller' => 'SalesOrders', 'action' => 'view', $salesOrderDetail->sales_order->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Vehicle') ?></th>
                    <td><?= $salesOrderDetail->has('vehicle') ? $this->Html->link($salesOrderDetail->vehicle->vin_number, ['controller' => 'Vehicles', 'action' => 'view', $salesOrderDetail->vehicle->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($salesOrderDetail->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Price') ?></th>
                    <td><?= $this->Number->format($salesOrderDetail->price) ?></td>
                </tr>
                <tr>
                    <th><?= __('Discount') ?></th>
                    <td><?= $this->Number->format($salesOrderDetail->discount) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
