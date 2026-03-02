<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Dealer $dealer
 * @var \Cake\Collection\CollectionInterface|string[] $dealerGroups
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Dealers'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="dealers form content">
            <?= $this->Form->create($dealer) ?>
            <fieldset>
                <legend><?= __('Add Dealer') ?></legend>
                <?php
                    echo $this->Form->control('group_id', ['options' => $dealerGroups]);
                    echo $this->Form->control('dealer_name');
                    echo $this->Form->control('address');
                    echo $this->Form->control('city');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
