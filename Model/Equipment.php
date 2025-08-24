<?php

App::uses('AppModel', 'Model');

/**
 * Equipment Model
 *
 * @property User $User
 */
class Equipment extends AppModel
{

    /**
     * Validation rules
     *
     * @var array
     */
    public $validate = [
        'title' => [
            'notBlank' => [
                'rule' => ['notBlank'],
                //'message' => 'Your custom message here',
                //'allowEmpty' => false,
                //'required' => false,
                //'last' => false, // Stop validation after this rule
                //'on' => 'create', // Limit validation to 'create' or 'update' operations
            ],
        ],
    ];

    // The Associations below have been created with all possible keys, those that are not needed can be removed

    /**
     * hasAndBelongsToMany associations
     *
     * @var array
     */
    public $hasAndBelongsToMany = [
        'User' => [
            'className' => 'User',
            'joinTable' => 'equipment_users',
            'foreignKey' => 'equipment_id',
            'associationForeignKey' => 'user_id',
            'unique' => 'keepExisting',
            'conditions' => '',
            'fields' => '',
            'order' => '',
            'limit' => '',
            'offset' => '',
            'finderQuery' => '',
        ],
    ];

    public function findAllByUserId(int $userId): array
    {
        return $this->query(
            "SELECT * FROM equipment AS Equipment
                JOIN equipment_users ON Equipment.id = equipment_users.equipment_id
                WHERE equipment_users.user_id = $userId;"
        );
    }

    public function findByIdAndUserId(int $id, int $userId): array
    {
        $result = $this->query(
            "SELECT * FROM equipment AS Equipment
                JOIN equipment_users ON Equipment.id = equipment_users.equipment_id
                WHERE equipment_users.user_id = $userId AND Equipment.id = $id
                LIMIT 1;"
        );

        return array_key_exists(0, $result) ? $result[0] : [];
    }
}
