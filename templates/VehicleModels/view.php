<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\VehicleModel $vehicleModel
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Vehicle Model'), ['action' => 'edit', $vehicleModel->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Vehicle Model'), ['action' => 'delete', $vehicleModel->id], ['confirm' => __('Are you sure you want to delete # {0}?', $vehicleModel->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Vehicle Models'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Vehicle Model'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="vehicleModels view content">
            <h3><?= h($vehicleModel->brand) ?></h3>
            <table>
                <tr>
                    <th><?= __('Brand') ?></th>
                    <td><?= h($vehicleModel->brand) ?></td>
                </tr>
                <tr>
                    <th><?= __('Model Name') ?></th>
                    <td><?= h($vehicleModel->model_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($vehicleModel->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Price') ?></th>
                    <td><?= $this->Number->format($vehicleModel->price) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
