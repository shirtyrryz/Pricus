<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\SalesReturn $salesReturn
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Sales Return'), ['action' => 'edit', $salesReturn->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Sales Return'), ['action' => 'delete', $salesReturn->id], ['confirm' => __('Are you sure you want to delete # {0}?', $salesReturn->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Sales Returns'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Sales Return'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="salesReturns view content">
            <h3><?= h($salesReturn->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Sales Order') ?></th>
                    <td><?= $salesReturn->has('sales_order') ? $this->Html->link($salesReturn->sales_order->status, ['controller' => 'SalesOrders', 'action' => 'view', $salesReturn->sales_order->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($salesReturn->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Refund Amount') ?></th>
                    <td><?= $this->Number->format($salesReturn->refund_amount) ?></td>
                </tr>
                <tr>
                    <th><?= __('Return Date') ?></th>
                    <td><?= h($salesReturn->return_date) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Reason') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($salesReturn->reason)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>
