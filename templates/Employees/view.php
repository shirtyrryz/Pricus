<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Employee $employee
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Employee'), ['action' => 'edit', $employee->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Employee'), ['action' => 'delete', $employee->id], ['confirm' => __('Are you sure you want to delete # {0}?', $employee->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Employees'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Employee'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="employees view content">
            <h3><?= h($employee->name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Dealer') ?></th>
                    <td><?= $employee->has('dealer') ? $this->Html->link($employee->dealer->dealer_name, ['controller' => 'Dealers', 'action' => 'view', $employee->dealer->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Name') ?></th>
                    <td><?= h($employee->name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Role') ?></th>
                    <td><?= h($employee->role) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($employee->id) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Sales Orders') ?></h4>
                <?php if (!empty($employee->sales_orders)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Dealer Id') ?></th>
                            <th><?= __('Customer Id') ?></th>
                            <th><?= __('Employee Id') ?></th>
                            <th><?= __('Order Date') ?></th>
                            <th><?= __('Total Amount') ?></th>
                            <th><?= __('Status') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($employee->sales_orders as $salesOrders) : ?>
                        <tr>
                            <td><?= h($salesOrders->id) ?></td>
                            <td><?= h($salesOrders->dealer_id) ?></td>
                            <td><?= h($salesOrders->customer_id) ?></td>
                            <td><?= h($salesOrders->employee_id) ?></td>
                            <td><?= h($salesOrders->order_date) ?></td>
                            <td><?= h($salesOrders->total_amount) ?></td>
                            <td><?= h($salesOrders->status) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'SalesOrders', 'action' => 'view', $salesOrders->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'SalesOrders', 'action' => 'edit', $salesOrders->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'SalesOrders', 'action' => 'delete', $salesOrders->id], ['confirm' => __('Are you sure you want to delete # {0}?', $salesOrders->id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
