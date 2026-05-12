<?php

namespace App\Models;

class User extends Model
{
    protected static string $table = 'users';

    public static function findByUsername(string $username): ?array
    {
        $stmt = self::db()->prepare(
            'SELECT id, username, password, name FROM users WHERE username = :username LIMIT 1'
        );
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function findById(string $id): ?array
    {
        $stmt = self::db()->prepare(
            'SELECT id, username, name FROM users WHERE id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }
    public static function all(): array
    {
        $stmt=self::db()->query('SELECT id,username,name From users');
        return $stmt->fetchAll();
    }
    public static function create(array $data):bool
    {
        $stmt =self::db()->prepare(
            'INSERT INTO users (username, password, name) VALUES (:username, :password, :name)'
        );
        return $stmt->execute([
            'username'=>$data['username'],
            'password'=>password_hash($data['password'],PASSWORD_DEFAULT),
            'name'=>$data['name'],
        ]);
    }
}
