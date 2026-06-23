<?php

use GraphQL\Type\Definition\Type;

class UserQuery {

    public static function users($userType) {
        return [
            'type' => Type::listOf($userType),
            'resolve' => function () {

                $service = new UserService();
                return $service->getUsers();
            }
        ];
    }

    public static function user($userType) {
        return [
            'type' => $userType,
            'args' => [
                'id' => Type::int(),
                'name' => Type::string(),
                'email' => Type::string()
            ],
            'resolve' => function ($root, $args) {

                $service = new UserService();
                return $service->getUser($args);
            }
        ];
    }
}