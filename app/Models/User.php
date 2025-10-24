<?php

namespace App\Models;

use App\Support\DB;
use PDO;

class User
{
    public int $id;
    public string $name;
    public string $phone;
    public ?string $email;
    public string $password_hash;
    public string $role;
    public int $status;
    public string $created_at;

    public static function find(int $id): ?self
    {
        $stmt = DB::getInstance()->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetchObject(self::class);
        return $user ?: null;
    }

    public static function findByPhone(string $phone): ?self
    {
        $stmt = DB::getInstance()->prepare("SELECT * FROM users WHERE phone = :phone");
        $stmt->execute(['phone' => $phone]);
        $user = $stmt->fetchObject(self::class);
        return $user ?: null;
    }

    public static function getNewUsersTodayCount(): int
    {
        $stmt = DB::getInstance()->query("SELECT COUNT(*) FROM users WHERE DATE(created_at) = CURDATE()");
        return (int)$stmt->fetchColumn();
    }

    public function save(): bool
    {
        if (isset($this->id)) {
            // Update existing user
            $stmt = DB::getInstance()->prepare(
                "UPDATE users SET name = :name, phone = :phone, email = :email, role = :role, status = :status, password_hash = :password_hash WHERE id = :id"
            );
            return $stmt->execute([
                'name' => $this->name,
                'phone' => $this->phone,
                'email' => $this->email,
                'role' => $this->role,
                'status' => $this->status,
                'password_hash' => $this->password_hash,
                'id' => $this->id,
            ]);
        } else {
            // Create new user
            $stmt = DB::getInstance()->prepare(
                "INSERT INTO users (name, phone, email, password_hash, role, status) VALUES (:name, :phone, :email, :password_hash, :role, :status)"
            );
            $result = $stmt->execute([
                'name' => $this->name,
                'phone' => $this->phone,
                'email' => $this->email,
                'password_hash' => $this->password_hash,
                'role' => $this->role,
                'status' => $this->status,
            ]);
            if ($result) {
                $this->id = (int)DB::getInstance()->lastInsertId();
            }
            return $result;
        }
    }

    public static function findAll(): array
    {
        $stmt = DB::getInstance()->query("SELECT * FROM users ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_CLASS, self::class);
    }

    public function delete(): bool
    {
        $stmt = DB::getInstance()->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute(['id' => $this->id]);
    }
}
