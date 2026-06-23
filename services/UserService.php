<?php

class UserService {

    private $repo;

    public function __construct() {
        $this->repo = new UserRepository();
    }

    public function getUsers() {
        return $this->repo->getAll();
    }

    public function getUser($request) {
        $key = array_key_first($request);

        return $this->repo->getByParam($key, $request[$key]);
    }

    public function createUser($data) {
        return $this->repo->create($data['name'], $data['email']);
    }
}