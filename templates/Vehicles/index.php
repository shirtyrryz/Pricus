<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Vehicle> $vehicles
 */
?>
<div class="vehicles index content">
    <?= $this->Html->link(__('New Vehicle'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Vehicles') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('dealer_id') ?></th>
                    <th><?= $this->Paginator->sort('model_id') ?></th>
                    <th><?= $this->Paginator->sort('vin_number') ?></th>
                    <th><?= $this->Paginator->sort('color') ?></th>
                    <th><?= $this->Paginator->sort('status') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vehicles as $vehicle): ?>
                <tr>
                    <td><?= $this->Number->format($vehicle->id) ?></td>
                    <td><?= $vehicle->has('dealer') ? $this->Html->link($vehicle->dealer->dealer_name, ['controller' => 'Dealers', 'action' => 'view', $vehicle->dealer->id]) : '' ?></td>
                    <td><?= $vehicle->has('vehicle_model') ? $this->Html->link($vehicle->vehicle_model->brand, ['controller' => 'VehicleModels', 'action' => 'view', $vehicle->vehicle_model->id]) : '' ?></td>
                    <td><?= h($vehicle->vin_number) ?></td>
                    <td><?= h($vehicle->color) ?></td>
                    <td><?= h($vehicle->status) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $vehicle->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $vehicle->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $vehicle->id], ['confirm' => __('Are you sure you want to delete # {0}?', $vehicle->id)]) ?>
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
