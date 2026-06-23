<?php

use GraphQL\Type\Schema;
use GraphQL\Type\Definition\ObjectType;

require_once __DIR__ . '/../services/UserService.php';
require_once __DIR__ . '/../repositories/UserRepository.php';

require_once __DIR__ . '/types/UserType.php';
require_once __DIR__ . '/queries/UserQuery.php';
require_once __DIR__ . '/mutations/UserMutation.php';

$userType = UserType::type();

$queryType = new ObjectType([
    'name' => 'Query',
    'fields' => [
        'users' => UserQuery::users($userType),
        'user'  => UserQuery::user($userType),
    ]
]);

$mutationType = new ObjectType([
    'name' => 'Mutation',
    'fields' => [
        'createUser' => UserMutation::createUser($userType),
    ]
]);

return new Schema([
    'query' => $queryType,
    'mutation' => $mutationType
]);