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
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $vehicleModel->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $vehicleModel->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Vehicle Models'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="vehicleModels form content">
            <?= $this->Form->create($vehicleModel) ?>
            <fieldset>
                <legend><?= __('Edit Vehicle Model') ?></legend>
                <?php
                    echo $this->Form->control('brand');
                    echo $this->Form->control('model_name');
                    echo $this->Form->control('price');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
