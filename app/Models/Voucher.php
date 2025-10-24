<?php

namespace App\Models;

use App\Support\DB;

class Voucher
{
    public int $id;
    public string $code;
    public int $plan_id;
    public string $status;
    public ?string $expires_at;
    public ?int $redeemed_by;
    public ?string $redeemed_at;
    public string $created_at;

    public static function findByCode(string $code): ?self
    {
        $stmt = DB::getInstance()->prepare("SELECT * FROM vouchers WHERE code = :code");
        $stmt->execute(['code' => $code]);
        $voucher = $stmt->fetchObject(self::class);
        return $voucher ?: null;
    }
}
