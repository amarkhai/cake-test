<div class="equipment form">
    <?php
    echo $this->Form->create('Equipment'); ?>
    <fieldset>
        <legend><?php
            echo __('Edit Equipment'); ?></legend>
        <?php
        echo $this->Form->input('id');
        echo $this->Form->input('title');
        echo $this->Form->input('description');
        echo $this->Form->input('User');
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
                    ['action' => 'delete', $this->Form->value('Equipment.id')],
                    ['confirm' => __('Are you sure you want to delete # %s?', $this->Form->value('Equipment.id'))]
            ); ?></li>
        <li><?php
            echo $this->Html->link(__('List Equipment'), ['action' => 'index']); ?></li>
        <li>
            <?php
            echo $this->Html->link(__('List Users'), ['controller' => 'users', 'action' => 'index']);
            ?>
        </li>
        <li>
            <?php
            echo $this->Html->link(__('New User'), ['controller' => 'users', 'action' => 'add']);
            ?>
        </li>
    </ul>
</div>
