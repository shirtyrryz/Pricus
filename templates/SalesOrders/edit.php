<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\SalesOrder $salesOrder
 * @var string[]|\Cake\Collection\CollectionInterface $dealers
 * @var string[]|\Cake\Collection\CollectionInterface $customers
 * @var string[]|\Cake\Collection\CollectionInterface $employees
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $salesOrder->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $salesOrder->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Sales Orders'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="salesOrders form content">
            <?= $this->Form->create($salesOrder) ?>
            <fieldset>
                <legend><?= __('Edit Sales Order') ?></legend>
                <?php
                    echo $this->Form->control('dealer_id', ['options' => $dealers]);
                    echo $this->Form->control('customer_id', ['options' => $customers]);
                    echo $this->Form->control('employee_id', ['options' => $employees]);
                    echo $this->Form->control('order_date');
                    echo $this->Form->control('total_amount');
                    echo $this->Form->control('status');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
