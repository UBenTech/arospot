<?php

// scripts/seed-demo.php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Support\DB;

// This is a simple seeder. For a larger application, you'd use a more robust
// seeder library or framework feature.

try {
    $pdo = DB::getInstance();

    // Reset tables
    $pdo->exec("SET foreign_key_checks = 0;");
    $pdo->exec("TRUNCATE TABLE admin_actions;");
    $pdo->exec("TRUNCATE TABLE agents;");
    $pdo->exec("TRUNCATE TABLE vouchers;");
    $pdo->exec("TRUNCATE TABLE sessions;");
    $pdo->exec("TRUNCATE TABLE payments;");
    $pdo->exec("TRUNCATE TABLE plans;");
    $pdo->exec("TRUNCATE TABLE users;");
    $pdo->exec("SET foreign_key_checks = 1;");

    echo "Tables truncated.\n";

    // Seed Users
    $pdo->exec("
        INSERT INTO `users` (`id`, `name`, `phone`, `email`, `password_hash`, `role`, `status`, `created_at`) VALUES
        (1,	'Super Admin',	'0700000000',	'admin@wifibilling.app',	'" . password_hash('password', PASSWORD_DEFAULT) . "',	'super_admin',	1,	NOW()),
        (2,	'Test Agent',	'0711111111',	'agent@wifibilling.app',	'" . password_hash('password', PASSWORD_DEFAULT) . "',	'agent',	1,	NOW());
    ");
    echo "Users seeded.\n";

    // Seed Plans
    $pdo->exec("
        INSERT INTO `plans` (`id`, `name`, `type`, `duration_minutes`, `data_mb`, `price_cents`, `currency`, `is_active`, `created_at`) VALUES
        (1,	'1 Hour Access',	'time',	60,	NULL,	200000,	'UGX',	1,	NOW()),
        (2,	'24 Hour Access',	'time',	1440,	NULL,	500000,	'UGX',	1,	NOW()),
        (3,	'10GB Data',	'data',	NULL,	10240,	1500000,	'UGX',	1,	NOW());
    ");
    echo "Plans seeded.\n";

    // Seed Agents
    $pdo->exec("
        INSERT INTO `agents` (`id`, `user_id`, `float_balance_cents`, `created_at`) VALUES
        (1,	2,	5000000,	NOW());
    ");
    echo "Agents seeded.\n";

    echo "Demo data seeded successfully!\n";

} catch (PDOException $e) {
    die("Seeding failed: " . $e->getMessage());
}
