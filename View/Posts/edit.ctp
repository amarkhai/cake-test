<div class="posts form">
    <?php
    echo $this->Form->create('Post'); ?>
    <fieldset>
        <legend><?php
            echo __('Edit Post'); ?></legend>
        <?php
        echo $this->Form->input('title');
        echo $this->Form->input('body');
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
                    ['action' => 'delete', $this->Form->value('Post.id')],
                    ['confirm' => __('Are you sure you want to delete # %s?', $this->Form->value('Post.id'))]
            ); ?></li>
        <li><?php
            echo $this->Html->link(__('List Posts'), ['action' => 'index']); ?></li>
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
