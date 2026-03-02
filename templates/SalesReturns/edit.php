<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\SalesReturn $salesReturn
 * @var string[]|\Cake\Collection\CollectionInterface $salesOrders
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $salesReturn->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $salesReturn->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Sales Returns'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="salesReturns form content">
            <?= $this->Form->create($salesReturn) ?>
            <fieldset>
                <legend><?= __('Edit Sales Return') ?></legend>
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
