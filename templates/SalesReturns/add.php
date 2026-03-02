<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\SalesReturn $salesReturn
 * @var \Cake\Collection\CollectionInterface|string[] $salesOrders
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Sales Returns'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="salesReturns form content">
            <?= $this->Form->create($salesReturn) ?>
            <fieldset>
                <legend><?= __('Add Sales Return') ?></legend>
                <?php
                    echo $this->Form->control('sales_order_id', ['options' => $salesOrders]);
                    echo $this->Form->control('return_date');
                    echo $this->Form->control('refund_amount');
                    echo $this->Form->control('reason');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
