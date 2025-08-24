<div class="users view">
    <h2><?php
        echo __('User'); ?></h2>
    <dl>
        <dt><?php
            echo __('Id'); ?></dt>
        <dd>
            <?php
            echo h($user['User']['id']); ?>
            &nbsp;
        </dd>
        <dt><?php
            echo __('Username'); ?></dt>
        <dd>
            <?php
            echo h($user['User']['username']); ?>
            &nbsp;
        </dd>
        <dt><?php
            echo __('Password'); ?></dt>
        <dd>
            <?php
            echo h($user['User']['password']); ?>
            &nbsp;
        </dd>
        <dt><?php
            echo __('Role'); ?></dt>
        <dd>
            <?php
            echo h($user['User']['role']); ?>
            &nbsp;
        </dd>
        <dt><?php
            echo __('Created'); ?></dt>
        <dd>
            <?php
            echo h($user['User']['created']); ?>
            &nbsp;
        </dd>
        <dt><?php
            echo __('Modified'); ?></dt>
        <dd>
            <?php
            echo h($user['User']['modified']); ?>
            &nbsp;
        </dd>
    </dl>
</div>
<div class="actions">
    <h3><?php
        echo __('Actions'); ?></h3>
    <ul>
        <li><?php
            echo $this->Html->link(__('Edit User'), ['action' => 'edit', $user['User']['id']]); ?> </li>
        <li><?php
            echo $this->Form->postLink(
                    __('Delete User'),
                    ['action' => 'delete', $user['User']['id']],
                    ['confirm' => __('Are you sure you want to delete # %s?', $user['User']['id'])]
            ); ?> </li>
        <li><?php
            echo $this->Html->link(__('List Users'), ['action' => 'index']); ?> </li>
        <li><?php
            echo $this->Html->link(__('New User'), ['action' => 'add']); ?> </li>
        <li><?php
            echo $this->Html->link(__('List Posts'), ['controller' => 'posts', 'action' => 'index']); ?> </li>
        <li><?php
            echo $this->Html->link(__('New Post'), ['controller' => 'posts', 'action' => 'add']); ?> </li>
    </ul>
</div>
<div class="related">
    <h3><?php
        echo __('Related Posts'); ?></h3>
    <?php
    if (!empty($user['Post'])): ?>
        <table cellpadding="0" cellspacing="0">
            <tr>
                <th><?php
                    echo __('Id'); ?></th>
                <th><?php
                    echo __('User Id'); ?></th>
                <th><?php
                    echo __('Title'); ?></th>
                <th><?php
                    echo __('Body'); ?></th>
                <th><?php
                    echo __('Created'); ?></th>
                <th><?php
                    echo __('Modified'); ?></th>
                <th class="actions"><?php
                    echo __('Actions'); ?></th>
            </tr>
            <?php
            foreach ($user['Post'] as $post): ?>
                <tr>
                    <td><?php
                        echo $post['id']; ?></td>
                    <td><?php
                        echo $post['user_id']; ?></td>
                    <td><?php
                        echo $post['title']; ?></td>
                    <td><?php
                        echo $post['body']; ?></td>
                    <td><?php
                        echo $post['created']; ?></td>
                    <td><?php
                        echo $post['modified']; ?></td>
                    <td class="actions">
                        <?php
                        echo $this->Html->link(__('View'), ['controller' => 'posts', 'action' => 'view', $post['id']]
                        ); ?>
                        <?php
                        echo $this->Html->link(__('Edit'), ['controller' => 'posts', 'action' => 'edit', $post['id']]
                        ); ?>
                        <?php
                        echo $this->Form->postLink(
                                __('Delete'),
                                ['controller' => 'posts', 'action' => 'delete', $post['id']],
                                ['confirm' => __('Are you sure you want to delete # %s?', $post['id'])]
                        ); ?>
                    </td>
                </tr>
            <?php
            endforeach; ?>
        </table>
    <?php
    endif; ?>

    <div class="actions">
        <ul>
            <li><?php
                echo $this->Html->link(__('New Post'), ['controller' => 'posts', 'action' => 'add']); ?> </li>
        </ul>
    </div>
</div>
