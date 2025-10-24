<?php

namespace App\Models;

use App\Support\DB;

class Payment
{
    public int $id;
    public int $user_id;
    public int $plan_id;
    public string $gateway;
    public int $amount_cents;
    public string $currency;
    public string $status;
    public string $merchant_ref;
    public ?string $provider_ref;
    public ?string $provider_txn_id;
    public ?string $paid_at;
    public ?string $metadata;
    public string $created_at;

    public static function findByMerchantRef(string $merchantRef): ?self
    {
        $stmt = DB::getInstance()->prepare("SELECT * FROM payments WHERE merchant_ref = :merchant_ref");
        $stmt->execute(['merchant_ref' => $merchantRef]);
        $payment = $stmt->fetchObject(self::class);
        return $payment ?: null;
    }

    public static function getTodayRevenue(): int
    {
        $stmt = DB::getInstance()->query("SELECT SUM(amount_cents) as total FROM payments WHERE status = 'confirmed' AND DATE(paid_at) = CURDATE()");
        return (int)$stmt->fetchColumn();
    }

    public static function getFailedPaymentsTodayCount(): int
    {
        $stmt = DB::getInstance()->query("SELECT COUNT(*) FROM payments WHERE status = 'failed' AND DATE(created_at) = CURDATE()");
        return (int)$stmt->fetchColumn();
    }

    public static function getRevenueLast30Days(): array
    {
        $stmt = DB::getInstance()->query("
            SELECT DATE(paid_at) as date, SUM(amount_cents) as total
            FROM payments
            WHERE status = 'confirmed' AND paid_at >= CURDATE() - INTERVAL 30 DAY
            GROUP BY DATE(paid_at)
            ORDER BY DATE(paid_at) ASC
        ");
        $results = $stmt->fetchAll();
        return [
            'labels' => array_column($results, 'date'),
            'data' => array_map(fn($row) => $row['total'] / 100, $results),
        ];
    }

    public static function findInDateRange(string $startDate, string $endDate): array
    {
        $stmt = DB::getInstance()->prepare("
            SELECT p.*, u.phone
            FROM payments p
            JOIN users u ON p.user_id = u.id
            WHERE DATE(p.created_at) BETWEEN :start_date AND :end_date
            ORDER BY p.created_at DESC
        ");
        $stmt->execute(['start_date' => $startDate, 'end_date' => $endDate]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function save(): bool
    {
        if (isset($this->id)) {
            $stmt = DB::getInstance()->prepare(
                "UPDATE payments SET status = :status, provider_ref = :provider_ref, provider_txn_id = :provider_txn_id, paid_at = :paid_at, metadata = :metadata WHERE id = :id"
            );
            return $stmt->execute([
                'status' => $this->status,
                'provider_ref' => $this->provider_ref,
                'provider_txn_id' => $this->provider_txn_id,
                'paid_at' => $this->paid_at,
                'metadata' => $this->metadata,
                'id' => $this->id,
            ]);
        } else {
            $stmt = DB::getInstance()->prepare(
                "INSERT INTO payments (user_id, plan_id, amount_cents, currency, status, merchant_ref, metadata) VALUES (:user_id, :plan_id, :amount_cents, :currency, :status, :merchant_ref, :metadata)"
            );
            $result = $stmt->execute([
                'user_id' => $this->user_id,
                'plan_id' => $this->plan_id,
                'amount_cents' => $this->amount_cents,
                'currency' => $this->currency,
                'status' => $this->status,
                'merchant_ref' => $this->merchant_ref,
                'metadata' => $this->metadata,
            ]);
            if ($result) {
                $this->id = (int)DB::getInstance()->lastInsertId();
            }
            return $result;
        }
    }
}
