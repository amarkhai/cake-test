<div class="posts view">
    <h2><?php
        echo __('Post'); ?></h2>
    <dl>
        <dt><?php
            echo __('Id'); ?></dt>
        <dd>
            <?php
            echo h($post['Post']['id']); ?>
            &nbsp;
        </dd>
        <dt><?php
            echo __('User'); ?></dt>
        <dd>
            <?php
            echo $this->Html->link(
                    $post['User']['id'],
                    ['controller' => 'users', 'action' => 'view', $post['User']['id']]
            ); ?>
            &nbsp;
        </dd>
        <dt><?php
            echo __('Title'); ?></dt>
        <dd>
            <?php
            echo h($post['Post']['title']); ?>
            &nbsp;
        </dd>
        <dt><?php
            echo __('Body'); ?></dt>
        <dd>
            <?php
            echo h($post['Post']['body']); ?>
            &nbsp;
        </dd>
        <dt><?php
            echo __('Created'); ?></dt>
        <dd>
            <?php
            echo h($post['Post']['created']); ?>
            &nbsp;
        </dd>
        <dt><?php
            echo __('Modified'); ?></dt>
        <dd>
            <?php
            echo h($post['Post']['modified']); ?>
            &nbsp;
        </dd>
    </dl>
</div>
<div class="actions">
    <h3><?php
        echo __('Actions'); ?></h3>
    <ul>
        <li><?php
            echo $this->Html->link(__('Edit Post'), ['action' => 'edit', $post['Post']['id']]); ?> </li>
        <li><?php
            echo $this->Form->postLink(
                    __('Delete Post'),
                    ['action' => 'delete', $post['Post']['id']],
                    ['confirm' => __('Are you sure you want to delete # %s?', $post['Post']['id'])]
            ); ?> </li>
        <li><?php
            echo $this->Html->link(__('List Posts'), ['action' => 'index']); ?> </li>
        <li><?php
            echo $this->Html->link(__('New Post'), ['action' => 'add']); ?> </li>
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
