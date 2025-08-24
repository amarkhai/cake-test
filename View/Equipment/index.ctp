<div class="equipment index">
    <h2><?php
        echo __('Equipment'); ?></h2>
    <table cellpadding="0" cellspacing="0">
        <tbody>
        <?php
        foreach ($equipment as $equipment): ?>
            <tr>
                <td><?php
                    echo h($equipment['Equipment']['id']); ?>&nbsp;
                </td>
                <td><?php
                    echo h($equipment['Equipment']['title']); ?>&nbsp;
                </td>
                <td><?php
                    echo h($equipment['Equipment']['description']); ?>&nbsp;
                </td>
                <td><?php
                    echo h($equipment['Equipment']['created']); ?>&nbsp;
                </td>
                <td><?php
                    echo h($equipment['Equipment']['modified']); ?>&nbsp;
                </td>
                <td class="actions">
                    <?php
                    echo $this->Html->link(__('View'), ['action' => 'view', $equipment['Equipment']['id']]); ?>
                    <?php
                    if ($isAdmin) {
                        echo $this->Html->link(__('Edit'), ['action' => 'edit', $equipment['Equipment']['id']]);
                    }
                    ?>
                    <?php
                    if ($isAdmin) {
                        echo $this->Form->postLink(
                                __('Delete'),
                                ['action' => 'delete', $equipment['Equipment']['id']],
                                ['confirm' => __('Are you sure you want to delete # %s?', $equipment['Equipment']['id'])]
                        );
                    }
                    ?>
                </td>
            </tr>
        <?php
        endforeach; ?>
        </tbody>
    </table>
</div>
<div class="actions">
    <h3><?php
        echo __('Actions'); ?></h3>
    <ul>
        <li>
            <?php
            if ($isAdmin) {
                echo $this->Html->link(__('New Equipment'), ['action' => 'add']);
            }
            ?>
        </li>
        <li>
            <?php
            if ($isAdmin) {
                echo $this->Html->link(__('List Users'), ['controller' => 'users', 'action' => 'index']);
            }
            ?>
        </li>
        <li>
            <?php
            if ($isAdmin) {
                echo $this->Html->link(__('New User'), ['controller' => 'users', 'action' => 'add']);
            }
            ?>
        </li>
    </ul>
</div>
