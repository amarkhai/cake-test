<div class="equipment form">
    <?php
    echo $this->Form->create('Equipment'); ?>
    <fieldset>
        <legend><?php
            echo __('Add Equipment'); ?></legend>
        <?php
        echo $this->Form->input('title');
        echo $this->Form->input('description');
        echo $this->Form->input('User', ['multiple' => true]);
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
