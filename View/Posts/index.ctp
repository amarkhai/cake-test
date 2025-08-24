<div class="posts index">
    <h2><?php
        echo __('Posts'); ?></h2>
    <table cellpadding="0" cellspacing="0">
        <thead>
        <tr>
            <th><?php
                echo $this->Paginator->sort('id'); ?></th>
            <th><?php
                echo $this->Paginator->sort('user_id'); ?></th>
            <th><?php
                echo $this->Paginator->sort('title'); ?></th>
            <th><?php
                echo $this->Paginator->sort('body'); ?></th>
            <th><?php
                echo $this->Paginator->sort('created'); ?></th>
            <th><?php
                echo $this->Paginator->sort('modified'); ?></th>
            <th class="actions"><?php
                echo __('Actions'); ?></th>
        </tr>
        </thead>
        <tbody>
        <?php
        foreach ($posts as $post): ?>
            <tr>
                <td><?php
                    echo h($post['Post']['id']); ?>&nbsp;
                </td>
                <td>
                    <?php
                    echo $this->Html->link(
                            $post['User']['id'],
                            ['controller' => 'users', 'action' => 'view', $post['User']['id']]
                    ); ?>
                </td>
                <td><?php
                    echo h($post['Post']['title']); ?>&nbsp;
                </td>
                <td><?php
                    echo h($post['Post']['body']); ?>&nbsp;
                </td>
                <td><?php
                    echo h($post['Post']['created']); ?>&nbsp;
                </td>
                <td><?php
                    echo h($post['Post']['modified']); ?>&nbsp;
                </td>
                <td class="actions">
                    <?php
                    echo $this->Html->link(__('View'), ['action' => 'view', $post['Post']['id']]); ?>
                    <?php
                    echo $this->Html->link(__('Edit'), ['action' => 'edit', $post['Post']['id']]); ?>
                    <?php
                    echo $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $post['Post']['id']],
                            ['confirm' => __('Are you sure you want to delete # %s?', $post['Post']['id'])]
                    ); ?>
                </td>
            </tr>
        <?php
        endforeach; ?>
        </tbody>
    </table>
    <p>
        <?php
        echo $this->Paginator->counter([
                'format' => __(
                        'Page {:page} of {:pages}, showing {:current} records out of {:count} total, starting on record {:start}, ending on {:end}'
                ),
        ]);
        ?>    </p>
    <div class="paging">
        <?php
        echo $this->Paginator->prev('< ' . __('previous'), [], null, ['class' => 'prev disabled']);
        echo $this->Paginator->numbers(['separator' => '']);
        echo $this->Paginator->next(__('next') . ' >', [], null, ['class' => 'next disabled']);
        ?>
    </div>
</div>
<div class="actions">
    <h3><?php
        echo __('Actions'); ?></h3>
    <ul>
        <li><?php
            echo $this->Html->link(__('New Post'), ['action' => 'add']); ?></li>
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
