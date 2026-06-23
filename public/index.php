<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/DB.php';
require_once __DIR__ . '/../graphql/schema.php';

use GraphQL\GraphQL;

header('Content-Type: application/json');

$schema = require __DIR__ . '/../graphql/schema.php';

$input = json_decode(file_get_contents('php://input'), true);

try {
    $result = GraphQL::executeQuery($schema, $input['query']);
    echo json_encode($result->toArray());
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}