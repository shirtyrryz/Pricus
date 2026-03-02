<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Dealer> $dealers
 */
?>
<div class="dealers index content">
    <?= $this->Html->link(__('New Dealer'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Dealers') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('group_id') ?></th>
                    <th><?= $this->Paginator->sort('dealer_name') ?></th>
                    <th><?= $this->Paginator->sort('city') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dealers as $dealer): ?>
                <tr>
                    <td><?= $this->Number->format($dealer->id) ?></td>
                    <td><?= $dealer->has('dealer_group') ? $this->Html->link($dealer->dealer_group->group_name, ['controller' => 'DealerGroups', 'action' => 'view', $dealer->dealer_group->id]) : '' ?></td>
                    <td><?= h($dealer->dealer_name) ?></td>
                    <td><?= h($dealer->city) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $dealer->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $dealer->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $dealer->id], ['confirm' => __('Are you sure you want to delete # {0}?', $dealer->id)]) ?>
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
