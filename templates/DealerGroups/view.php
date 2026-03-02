<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DealerGroup $dealerGroup
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Dealer Group'), ['action' => 'edit', $dealerGroup->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Dealer Group'), ['action' => 'delete', $dealerGroup->id], ['confirm' => __('Are you sure you want to delete # {0}?', $dealerGroup->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Dealer Groups'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Dealer Group'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="dealerGroups view content">
            <h3><?= h($dealerGroup->group_name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Group Name') ?></th>
                    <td><?= h($dealerGroup->group_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($dealerGroup->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created At') ?></th>
                    <td><?= h($dealerGroup->created_at) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
