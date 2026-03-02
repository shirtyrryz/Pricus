<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\DealerGroup> $dealerGroups
 */
?>
<div class="dealerGroups index content">
    <?= $this->Html->link(__('New Dealer Group'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Dealer Groups') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('group_name') ?></th>
                    <th><?= $this->Paginator->sort('created_at') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dealerGroups as $dealerGroup): ?>
                <tr>
                    <td><?= $this->Number->format($dealerGroup->id) ?></td>
                    <td><?= h($dealerGroup->group_name) ?></td>
                    <td><?= h($dealerGroup->created_at) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $dealerGroup->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $dealerGroup->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $dealerGroup->id], ['confirm' => __('Are you sure you want to delete # {0}?', $dealerGroup->id)]) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>
