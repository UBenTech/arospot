<?php

namespace App\Models;

use App\Support\DB;

class Agent
{
    public int $id;
    public int $user_id;
    public int $float_balance_cents;
    public string $created_at;

    public static function findByUserId(int $userId): ?self
    {
        $stmt = DB::getInstance()->prepare("SELECT * FROM agents WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        $agent = $stmt->fetchObject(self::class);
        return $agent ?: null;
    }
}
