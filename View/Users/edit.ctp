<div class="users form">
    <?php
    echo $this->Form->create('User'); ?>
    <fieldset>
        <legend><?php
            echo __('Edit User'); ?></legend>
        <?php
        echo $this->Form->input('id');
        echo $this->Form->input('username');
        echo $this->Form->input('password');
        echo $this->Form->input('role');
        ?>
    </fieldset>
    <?php
    echo $this->Form->end(__('Submit')); ?>
</div>
<div class="actions">
    <h3><?php
        echo __('Actions'); ?></h3>
    <ul>

        <li><?php
            echo $this->Form->postLink(
                    __('Delete'),
                    ['action' => 'delete', $this->Form->value('User.id')],
                    ['confirm' => __('Are you sure you want to delete # %s?', $this->Form->value('User.id'))]
            ); ?></li>
        <li><?php
            echo $this->Html->link(__('List Users'), ['action' => 'index']); ?></li>
        <li><?php
            echo $this->Html->link(__('List Posts'), ['controller' => 'posts', 'action' => 'index']); ?> </li>
        <li><?php
            echo $this->Html->link(__('New Post'), ['controller' => 'posts', 'action' => 'add']); ?> </li>
    </ul>
</div>
