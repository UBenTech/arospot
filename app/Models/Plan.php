<?php

namespace App\Models;

use App\Support\DB;

class Plan
{
    public int $id;
    public string $name;
    public string $type;
    public ?int $duration_minutes;
    public ?int $data_mb;
    public int $price_cents;
    public string $currency;
    public int $is_active;
    public string $created_at;

    public static function find(int $id): ?self
    {
        $stmt = DB::getInstance()->prepare("SELECT * FROM plans WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $plan = $stmt->fetchObject(self::class);
        return $plan ?: null;
    }

    public static function findAllActive(): array
    {
        $stmt = DB::getInstance()->query("SELECT * FROM plans WHERE is_active = 1 ORDER BY price_cents ASC");
        return $stmt->fetchAll(\PDO::FETCH_CLASS, self::class);
    }

    public static function getTopPlans(): array
    {
        $stmt = DB::getInstance()->query("
            SELECT p.name, COUNT(s.id) as session_count
            FROM plans p
            JOIN sessions s ON p.id = s.plan_id
            GROUP BY p.name
            ORDER BY session_count DESC
            LIMIT 5
        ");
        $results = $stmt->fetchAll();
        return [
            'labels' => array_column($results, 'name'),
            'data' => array_column($results, 'session_count'),
        ];
    }

    public static function findAll(): array
    {
        $stmt = DB::getInstance()->query("SELECT * FROM plans ORDER BY created_at DESC");
        return $stmt->fetchAll(\PDO::FETCH_CLASS, self::class);
    }

    public function save(): bool
    {
        if (isset($this->id)) {
            $stmt = DB::getInstance()->prepare(
                "UPDATE plans SET name = :name, type = :type, duration_minutes = :duration_minutes, data_mb = :data_mb, price_cents = :price_cents, currency = :currency, is_active = :is_active WHERE id = :id"
            );
            return $stmt->execute([
                'name' => $this->name,
                'type' => $this->type,
                'duration_minutes' => $this->duration_minutes,
                'data_mb' => $this->data_mb,
                'price_cents' => $this->price_cents,
                'currency' => $this->currency,
                'is_active' => $this->is_active,
                'id' => $this->id,
            ]);
        } else {
            $stmt = DB::getInstance()->prepare(
                "INSERT INTO plans (name, type, duration_minutes, data_mb, price_cents, currency, is_active) VALUES (:name, :type, :duration_minutes, :data_mb, :price_cents, :currency, :is_active)"
            );
            $result = $stmt->execute([
                'name' => $this->name,
                'type' => $this->type,
                'duration_minutes' => $this->duration_minutes,
                'data_mb' => $this->data_mb,
                'price_cents' => $this->price_cents,
                'currency' => $this->currency,
                'is_active' => $this->is_active,
            ]);
            if ($result) {
                $this->id = (int)DB::getInstance()->lastInsertId();
            }
            return $result;
        }
    }

    public function delete(): bool
    {
        $stmt = DB::getInstance()->prepare("DELETE FROM plans WHERE id = :id");
        return $stmt->execute(['id' => $this->id]);
    }
}
