<?php

App::uses('AppModel', 'Model');
App::uses('BlowfishPasswordHasher', 'Controller/Component/Auth');

/**
 * User Model
 *
 * @property Post $Post
 */
class User extends AppModel
{
    const ROLE_ADMIN = 'admin';
    const ROLE_PHOTOGRAPHER = 'photographer';

    /**
     * Validation rules
     *
     * @var array
     */
    public $validate = [
        'username' => [
            'required' => [
                'rule' => 'notBlank',
                'message' => 'A username is required',
            ],
        ],
        'password' => [
            'required' => [
                'rule' => 'notBlank',
                'message' => 'A password is required',
            ],
        ],
        'role' => [
            'valid' => [
                'rule' => ['inList', ['admin', 'photographer']],
                'message' => 'Please enter a valid role',
                'allowEmpty' => false,
            ],
        ],
    ];

    // The Associations below have been created with all possible keys, those that are not needed can be removed

    /**
     * hasMany associations
     *
     * @var array
     */
    public $hasMany = [
        'Post' => [
            'className' => 'Post',
            'foreignKey' => 'user_id',
            'dependent' => false,
            'conditions' => '',
            'fields' => '',
            'order' => '',
            'limit' => '',
            'offset' => '',
            'exclusive' => '',
            'finderQuery' => '',
            'counterQuery' => '',
        ],
    ];

    public static function isAdmin(string $role): bool
    {
        return $role === self::ROLE_ADMIN;
    }

    public function beforeSave($options = [])
    {
        if (isset($this->data[$this->alias]['password'])) {
            $passwordHasher = new BlowfishPasswordHasher();
            $this->data[$this->alias]['password'] = $passwordHasher->hash(
                $this->data[$this->alias]['password']
            );
        }
        return true;
    }

    public function findPhotographers(): array
    {
        return $this->query(
            sprintf(
                "SELECT * FROM users AS User WHERE User.role = '%s';",
                self::ROLE_PHOTOGRAPHER
            )
        );
    }
}
