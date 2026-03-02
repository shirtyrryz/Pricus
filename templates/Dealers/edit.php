<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Dealer $dealer
 * @var string[]|\Cake\Collection\CollectionInterface $dealerGroups
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $dealer->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $dealer->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Dealers'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="dealers form content">
            <?= $this->Form->create($dealer) ?>
            <fieldset>
                <legend><?= __('Edit Dealer') ?></legend>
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
