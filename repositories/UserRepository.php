<?php

class UserRepository {

    public function getAll() {
        $db = DB::connect();
        $result = $db->query("SELECT * FROM users");

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getByParam($key, $value) {
        $db = DB::connect();

        $allowed = ['id', 'name', 'email'];

        if (!in_array($key, $allowed)) {
            throw new Exception("Invalid column");
        }

        $stmt = $db->prepare("SELECT * FROM users WHERE $key = ?");

        $stmt->bind_param("s", $value);
        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    public function create($name, $email) {
        $db = DB::connect();

        $stmt = $db->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $email);
        $stmt->execute();

        return [
            'id' => $db->insert_id,
            'name' => $name,
            'email' => $email
        ];
    }
}