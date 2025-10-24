<?php

namespace App\Models;

use App\Support\DB;

class AdminAction
{
    public int $id;
    public int $admin_id;
    public string $action;
    public ?string $subject_type;
    public ?int $subject_id;
    public ?string $payload;
    public string $created_at;

    public function save(): bool
    {
        $stmt = DB::getInstance()->prepare(
            "INSERT INTO admin_actions (admin_id, action, subject_type, subject_id, payload) VALUES (:admin_id, :action, :subject_type, :subject_id, :payload)"
        );
        $result = $stmt->execute([
            'admin_id' => $this->admin_id,
            'action' => $this->action,
            'subject_type' => $this->subject_type,
            'subject_id' => $this->subject_id,
            'payload' => $this->payload,
        ]);
        if ($result) {
            $this->id = (int)DB::getInstance()->lastInsertId();
        }
        return $result;
    }
}
