<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\SalesOrder $salesOrder
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Sales Order'), ['action' => 'edit', $salesOrder->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Sales Order'), ['action' => 'delete', $salesOrder->id], ['confirm' => __('Are you sure you want to delete # {0}?', $salesOrder->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Sales Orders'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Sales Order'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="salesOrders view content">
            <h3><?= h($salesOrder->status) ?></h3>
            <table>
                <tr>
                    <th><?= __('Dealer') ?></th>
                    <td><?= $salesOrder->has('dealer') ? $this->Html->link($salesOrder->dealer->dealer_name, ['controller' => 'Dealers', 'action' => 'view', $salesOrder->dealer->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Customer') ?></th>
                    <td><?= $salesOrder->has('customer') ? $this->Html->link($salesOrder->customer->name, ['controller' => 'Customers', 'action' => 'view', $salesOrder->customer->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Employee') ?></th>
                    <td><?= $salesOrder->has('employee') ? $this->Html->link($salesOrder->employee->name, ['controller' => 'Employees', 'action' => 'view', $salesOrder->employee->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($salesOrder->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($salesOrder->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Total Amount') ?></th>
                    <td><?= $this->Number->format($salesOrder->total_amount) ?></td>
                </tr>
                <tr>
                    <th><?= __('Order Date') ?></th>
                    <td><?= h($salesOrder->order_date) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Invoices') ?></h4>
                <?php if (!empty($salesOrder->invoices)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Sales Order Id') ?></th>
                            <th><?= __('Invoice Date') ?></th>
                            <th><?= __('Due Date') ?></th>
                            <th><?= __('Amount Due') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($salesOrder->invoices as $invoices) : ?>
                        <tr>
                            <td><?= h($invoices->id) ?></td>
                            <td><?= h($invoices->sales_order_id) ?></td>
                            <td><?= h($invoices->invoice_date) ?></td>
                            <td><?= h($invoices->due_date) ?></td>
                            <td><?= h($invoices->amount_due) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Invoices', 'action' => 'view', $invoices->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Invoices', 'action' => 'edit', $invoices->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Invoices', 'action' => 'delete', $invoices->id], ['confirm' => __('Are you sure you want to delete # {0}?', $invoices->id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Sales Order Details') ?></h4>
                <?php if (!empty($salesOrder->sales_order_details)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Sales Order Id') ?></th>
                            <th><?= __('Vehicle Id') ?></th>
                            <th><?= __('Price') ?></th>
                            <th><?= __('Discount') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($salesOrder->sales_order_details as $salesOrderDetails) : ?>
                        <tr>
                            <td><?= h($salesOrderDetails->id) ?></td>
                            <td><?= h($salesOrderDetails->sales_order_id) ?></td>
                            <td><?= h($salesOrderDetails->vehicle_id) ?></td>
                            <td><?= h($salesOrderDetails->price) ?></td>
                            <td><?= h($salesOrderDetails->discount) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'SalesOrderDetails', 'action' => 'view', $salesOrderDetails->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'SalesOrderDetails', 'action' => 'edit', $salesOrderDetails->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'SalesOrderDetails', 'action' => 'delete', $salesOrderDetails->id], ['confirm' => __('Are you sure you want to delete # {0}?', $salesOrderDetails->id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Sales Returns') ?></h4>
                <?php if (!empty($salesOrder->sales_returns)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Sales Order Id') ?></th>
                            <th><?= __('Return Date') ?></th>
                            <th><?= __('Refund Amount') ?></th>
                            <th><?= __('Reason') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($salesOrder->sales_returns as $salesReturns) : ?>
                        <tr>
                            <td><?= h($salesReturns->id) ?></td>
                            <td><?= h($salesReturns->sales_order_id) ?></td>
                            <td><?= h($salesReturns->return_date) ?></td>
                            <td><?= h($salesReturns->refund_amount) ?></td>
                            <td><?= h($salesReturns->reason) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'SalesReturns', 'action' => 'view', $salesReturns->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'SalesReturns', 'action' => 'edit', $salesReturns->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'SalesReturns', 'action' => 'delete', $salesReturns->id], ['confirm' => __('Are you sure you want to delete # {0}?', $salesReturns->id)]) ?>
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
