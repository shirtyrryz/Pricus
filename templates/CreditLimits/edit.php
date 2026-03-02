<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\CreditLimit $creditLimit
 * @var string[]|\Cake\Collection\CollectionInterface $dealers
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $creditLimit->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $creditLimit->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Credit Limits'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="creditLimits form content">
            <?= $this->Form->create($creditLimit) ?>
            <fieldset>
                <legend><?= __('Edit Credit Limit') ?></legend>
                <?php
                    echo $this->Form->control('dealer_id', ['options' => $dealers]);
                    echo $this->Form->control('limit_amount');
                    echo $this->Form->control('effective_date');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
