<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Vehicle $vehicle
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Vehicle'), ['action' => 'edit', $vehicle->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Vehicle'), ['action' => 'delete', $vehicle->id], ['confirm' => __('Are you sure you want to delete # {0}?', $vehicle->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Vehicles'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Vehicle'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="vehicles view content">
            <h3><?= h($vehicle->vin_number) ?></h3>
            <table>
                <tr>
                    <th><?= __('Dealer') ?></th>
                    <td><?= $vehicle->has('dealer') ? $this->Html->link($vehicle->dealer->dealer_name, ['controller' => 'Dealers', 'action' => 'view', $vehicle->dealer->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Vehicle Model') ?></th>
                    <td><?= $vehicle->has('vehicle_model') ? $this->Html->link($vehicle->vehicle_model->brand, ['controller' => 'VehicleModels', 'action' => 'view', $vehicle->vehicle_model->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Vin Number') ?></th>
                    <td><?= h($vehicle->vin_number) ?></td>
                </tr>
                <tr>
                    <th><?= __('Color') ?></th>
                    <td><?= h($vehicle->color) ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($vehicle->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($vehicle->id) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Sales Order Details') ?></h4>
                <?php if (!empty($vehicle->sales_order_details)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Sales Order Id') ?></th>
                            <th><?= __('Vehicle Id') ?></th>
                            <th><?= __('Price') ?></th>
                            <th><?= __('Discount') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($vehicle->sales_order_details as $salesOrderDetails) : ?>
                        <tr>
                            <td><?= h($salesOrderDetails->id) ?></td>
                            <td><?= h($salesOrderDetails->sales_order_id) ?></td>
                            <td><?= h($salesOrderDetails->vehicle_id) ?></td>
                            <td><?= h($salesOrderDetails->price) ?></td>
                            <td><?= h($salesOrderDetails->discount) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'SalesOrderDetails', 'action' => 'view', $salesOrderDetails->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'SalesOrderDetails', 'action' => 'edit', $salesOrderDetails->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'SalesOrderDetails', 'action' => 'delete', $salesOrderDetails->id], ['confirm' => __('Are you sure you want to delete # {0}?', $salesOrderDetails->id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
