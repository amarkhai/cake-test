<div class="equipment view">
    <h2><?php
        echo __('Equipment'); ?></h2>
    <dl>
        <dt><?php
            echo __('Id'); ?></dt>
        <dd>
            <?php
            echo h($equipment['Equipment']['id']); ?>
            &nbsp;
        </dd>
        <dt><?php
            echo __('Title'); ?></dt>
        <dd>
            <?php
            echo h($equipment['Equipment']['title']); ?>
            &nbsp;
        </dd>
        <dt><?php
            echo __('Description'); ?></dt>
        <dd>
            <?php
            echo h($equipment['Equipment']['description']); ?>
            &nbsp;
        </dd>
        <dt><?php
            echo __('Created'); ?></dt>
        <dd>
            <?php
            echo h($equipment['Equipment']['created']); ?>
            &nbsp;
        </dd>
        <dt><?php
            echo __('Modified'); ?></dt>
        <dd>
            <?php
            echo h($equipment['Equipment']['modified']); ?>
            &nbsp;
        </dd>
    </dl>
</div>
<div class="actions">
    <h3><?php
        echo __('Actions'); ?></h3>
    <ul>
        <li><?php
            if ($isAdmin) {
                echo $this->Html->link(__('Edit Equipment'), ['action' => 'edit', $equipment['Equipment']['id']]);
            }
            ?> </li>
        <li><?php
            if ($isAdmin) {
                echo $this->Form->postLink(
                        __('Delete Equipment'),
                        ['action' => 'delete', $equipment['Equipment']['id']],
                        ['confirm' => __('Are you sure you want to delete # %s?', $equipment['Equipment']['id'])]
                );
            }
            ?> </li>
        <li><?php
            echo $this->Html->link(__('List Equipment'), ['action' => 'index']); ?> </li>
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
<div class="related">
    <h3><?php
        echo __('Related Users'); ?></h3>
    <?php
    if (!empty($equipment['User'])): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th><?php
                    echo __('Id'); ?></th>
                <th><?php
                    echo __('Username'); ?></th>
                <th><?php
                    echo __('Password'); ?></th>
                <th><?php
                    echo __('Role'); ?></th>
                <th><?php
                    echo __('Created'); ?></th>
                <th><?php
                    echo __('Modified'); ?></th>
                <th class="actions"><?php
                    echo __('Actions'); ?></th>
            </tr>
            <?php
            foreach ($equipment['User'] as $user): ?>
                <tr>
                    <td><?php
                        echo $user['id']; ?></td>
                    <td><?php
                        echo $user['username']; ?></td>
                    <td><?php
                        echo $user['password']; ?></td>
                    <td><?php
                        echo $user['role']; ?></td>
                    <td><?php
                        echo $user['created']; ?></td>
                    <td><?php
                        echo $user['modified']; ?></td>
                    <td class="actions">
                        <?php
                        echo $this->Html->link(__('View'), ['controller' => 'users', 'action' => 'view', $user['id']]
                        ); ?>
                        <?php
                        if ($isAdmin) {
                            echo $this->Html->link(
                                    __('Edit'),
                                    ['controller' => 'users', 'action' => 'edit', $user['id']]
                            );
                        }
                        ?>
                        <?php
                        if ($isAdmin) {
                            echo $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'users', 'action' => 'delete', $user['id']],
                                    ['confirm' => __('Are you sure you want to delete # %s?', $user['id'])]
                            );
                        }
                        ?>
                    </td>
                </tr>
            <?php
            endforeach; ?>
        </table>
    <?php
    endif; ?>

    <div class="actions">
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
</div>
