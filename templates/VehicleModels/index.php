<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\VehicleModel> $vehicleModels
 */
?>
<div class="vehicleModels index content">
    <?= $this->Html->link(__('New Vehicle Model'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Vehicle Models') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('brand') ?></th>
                    <th><?= $this->Paginator->sort('model_name') ?></th>
                    <th><?= $this->Paginator->sort('price') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vehicleModels as $vehicleModel): ?>
                <tr>
                    <td><?= $this->Number->format($vehicleModel->id) ?></td>
                    <td><?= h($vehicleModel->brand) ?></td>
                    <td><?= h($vehicleModel->model_name) ?></td>
                    <td><?= $this->Number->format($vehicleModel->price) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $vehicleModel->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $vehicleModel->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $vehicleModel->id], ['confirm' => __('Are you sure you want to delete # {0}?', $vehicleModel->id)]) ?>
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
