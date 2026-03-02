<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\SalesOrderDetail $salesOrderDetail
 * @var string[]|\Cake\Collection\CollectionInterface $salesOrders
 * @var string[]|\Cake\Collection\CollectionInterface $vehicles
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $salesOrderDetail->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $salesOrderDetail->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Sales Order Details'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="salesOrderDetails form content">
            <?= $this->Form->create($salesOrderDetail) ?>
            <fieldset>
                <legend><?= __('Edit Sales Order Detail') ?></legend>
                <?php
                    echo $this->Form->control('sales_order_id', ['options' => $salesOrders]);
                    echo $this->Form->control('vehicle_id', ['options' => $vehicles]);
                    echo $this->Form->control('price');
                    echo $this->Form->control('discount');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
