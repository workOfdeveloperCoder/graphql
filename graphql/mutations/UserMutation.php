<?php

use GraphQL\Type\Definition\Type;

class UserMutation {

    public static function createUser($userType) {
        return [
            'type' => $userType,
            'args' => [
                'name' => Type::nonNull(Type::string()),
                'email' => Type::nonNull(Type::string())
            ],
            'resolve' => function ($root, $args) {

                $service = new UserService();
                return $service->createUser($args);
            }
        ];
    }
}