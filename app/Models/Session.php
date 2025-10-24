<?php

namespace App\Models;

use App\Support\DB;

class Session
{
    public int $id;
    public int $user_id;
    public int $plan_id;
    public string $status;
    public string $start_at;
    public string $end_at;
    public int $bytes_up;
    public int $bytes_down;
    public ?string $mac_addr;
    public ?string $ip_addr;
    public ?string $radius_session_id;
    public ?string $disconnected_at;
    public string $created_at;

    public function save(): bool
    {
        $stmt = DB::getInstance()->prepare(
            "INSERT INTO sessions (user_id, plan_id, status, start_at, end_at) VALUES (:user_id, :plan_id, :status, :start_at, :end_at)"
        );
        $result = $stmt->execute([
            'user_id' => $this->user_id,
            'plan_id' => $this->plan_id,
            'status' => $this->status,
            'start_at' => $this->start_at,
            'end_at' => $this->end_at,
        ]);
        if ($result) {
            $this->id = (int)DB::getInstance()->lastInsertId();
        }
        return $result;
    }

    public static function findActiveByUserId(int $userId): ?self
    {
        $stmt = DB::getInstance()->prepare("SELECT * FROM sessions WHERE user_id = :user_id AND status = 'active' ORDER BY end_at DESC LIMIT 1");
        $stmt->execute(['user_id' => $userId]);
        $session = $stmt->fetchObject(self::class);
        return $session ?: null;
    }

    public static function getActiveSessionCount(): int
    {
        $stmt = DB::getInstance()->query("SELECT COUNT(*) FROM sessions WHERE status = 'active'");
        return (int)$stmt->fetchColumn();
    }

    public static function findByDate(string $date): array
    {
        $stmt = DB::getInstance()->prepare("
            SELECT s.*, u.phone
            FROM sessions s
            JOIN users u ON s.user_id = u.id
            WHERE DATE(s.created_at) = :date
            ORDER BY s.created_at DESC
        ");
        $stmt->execute(['date' => $date]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
