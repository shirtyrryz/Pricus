<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Dealer $dealer
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Dealer'), ['action' => 'edit', $dealer->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Dealer'), ['action' => 'delete', $dealer->id], ['confirm' => __('Are you sure you want to delete # {0}?', $dealer->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Dealers'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Dealer'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="dealers view content">
            <h3><?= h($dealer->dealer_name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Dealer Group') ?></th>
                    <td><?= $dealer->has('dealer_group') ? $this->Html->link($dealer->dealer_group->group_name, ['controller' => 'DealerGroups', 'action' => 'view', $dealer->dealer_group->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Dealer Name') ?></th>
                    <td><?= h($dealer->dealer_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('City') ?></th>
                    <td><?= h($dealer->city) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($dealer->id) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Address') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($dealer->address)); ?>
                </blockquote>
            </div>
            <div class="related">
                <h4><?= __('Related Credit Limits') ?></h4>
                <?php if (!empty($dealer->credit_limits)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Dealer Id') ?></th>
                            <th><?= __('Limit Amount') ?></th>
                            <th><?= __('Effective Date') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($dealer->credit_limits as $creditLimits) : ?>
                        <tr>
                            <td><?= h($creditLimits->id) ?></td>
                            <td><?= h($creditLimits->dealer_id) ?></td>
                            <td><?= h($creditLimits->limit_amount) ?></td>
                            <td><?= h($creditLimits->effective_date) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'CreditLimits', 'action' => 'view', $creditLimits->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'CreditLimits', 'action' => 'edit', $creditLimits->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'CreditLimits', 'action' => 'delete', $creditLimits->id], ['confirm' => __('Are you sure you want to delete # {0}?', $creditLimits->id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Employees') ?></h4>
                <?php if (!empty($dealer->employees)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Dealer Id') ?></th>
                            <th><?= __('Name') ?></th>
                            <th><?= __('Role') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($dealer->employees as $employees) : ?>
                        <tr>
                            <td><?= h($employees->id) ?></td>
                            <td><?= h($employees->dealer_id) ?></td>
                            <td><?= h($employees->name) ?></td>
                            <td><?= h($employees->role) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Employees', 'action' => 'view', $employees->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Employees', 'action' => 'edit', $employees->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Employees', 'action' => 'delete', $employees->id], ['confirm' => __('Are you sure you want to delete # {0}?', $employees->id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Sales Orders') ?></h4>
                <?php if (!empty($dealer->sales_orders)) : ?>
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
                        <?php foreach ($dealer->sales_orders as $salesOrders) : ?>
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
            <div class="related">
                <h4><?= __('Related Vehicles') ?></h4>
                <?php if (!empty($dealer->vehicles)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Dealer Id') ?></th>
                            <th><?= __('Model Id') ?></th>
                            <th><?= __('Vin Number') ?></th>
                            <th><?= __('Color') ?></th>
                            <th><?= __('Status') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($dealer->vehicles as $vehicles) : ?>
                        <tr>
                            <td><?= h($vehicles->id) ?></td>
                            <td><?= h($vehicles->dealer_id) ?></td>
                            <td><?= h($vehicles->model_id) ?></td>
                            <td><?= h($vehicles->vin_number) ?></td>
                            <td><?= h($vehicles->color) ?></td>
                            <td><?= h($vehicles->status) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Vehicles', 'action' => 'view', $vehicles->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Vehicles', 'action' => 'edit', $vehicles->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Vehicles', 'action' => 'delete', $vehicles->id], ['confirm' => __('Are you sure you want to delete # {0}?', $vehicles->id)]) ?>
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
