<?php

class Customer
{
    public static function findByUserId(int $userId): ?array
    {
        $stmt = getDB()->prepare('SELECT c.*, CASE WHEN v.vip_id IS NOT NULL THEN 1 ELSE 0 END as is_vip
            FROM customers c
            LEFT JOIN vip_customers v ON v.customer_id = c.customer_id
            WHERE c.user_id = ?');
        $stmt->execute([$userId]);
        return $stmt->fetch() ?: null;
    }

    public static function findById(int $id): ?array
    {
        $stmt = getDB()->prepare('SELECT c.*, CASE WHEN v.vip_id IS NOT NULL THEN 1 ELSE 0 END as is_vip
            FROM customers c
            LEFT JOIN vip_customers v ON v.customer_id = c.customer_id
            WHERE c.customer_id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(int $userId, string $name, string $phone): int
    {
        $stmt = getDB()->prepare('INSERT INTO customers (user_id, customer_name, phone) VALUES (?, ?, ?)');
        $stmt->execute([$userId, $name, $phone]);
        return (int) getDB()->lastInsertId();
    }

    public static function count(): int
    {
        return (int) getDB()->query('SELECT COUNT(*) FROM customers')->fetchColumn();
    }

    public static function all(): array
    {
        $sql = 'SELECT c.*, u.email,
                CASE WHEN v.vip_id IS NOT NULL THEN 1 ELSE 0 END as is_vip
                FROM customers c
                LEFT JOIN users u ON u.id = c.user_id
                LEFT JOIN vip_customers v ON v.customer_id = c.customer_id
                ORDER BY c.customer_name';
        return getDB()->query($sql)->fetchAll();
    }

    public static function normalizePhone(string $phone): string
    {
        return preg_replace('/\D+/', '', $phone) ?? '';
    }

    public static function findByPhone(string $phone): ?array
    {
        $normalized = self::normalizePhone($phone);
        if ($normalized === '') {
            return null;
        }
        $stmt = getDB()->prepare('SELECT c.*, CASE WHEN v.vip_id IS NOT NULL THEN 1 ELSE 0 END as is_vip
            FROM customers c
            LEFT JOIN vip_customers v ON v.customer_id = c.customer_id
            WHERE REPLACE(REPLACE(REPLACE(c.phone, " ", ""), "-", ""), "+", "") = ?
            ORDER BY c.customer_id ASC
            LIMIT 1');
        $stmt->execute([$normalized]);
        return $stmt->fetch() ?: null;
    }

    public static function findOrCreateWalkIn(string $name, ?string $phone = null): int
    {
        $phone = trim($phone ?? '');
        if ($phone !== '') {
            $existing = self::findByPhone($phone);
            if ($existing) {
                return (int) $existing['customer_id'];
            }
        }
        $stmt = getDB()->prepare('SELECT customer_id FROM customers WHERE customer_name = ? AND user_id IS NULL LIMIT 1');
        $stmt->execute([$name]);
        $row = $stmt->fetch();
        if ($row) {
            return (int) $row['customer_id'];
        }
        $stmt = getDB()->prepare('INSERT INTO customers (user_id, customer_name, phone) VALUES (NULL, ?, ?)');
        $stmt->execute([$name, $phone]);
        return (int) getDB()->lastInsertId();
    }

    public static function setVip(int $customerId, bool $vip): void
    {
        if ($vip) {
            $stmt = getDB()->prepare('INSERT IGNORE INTO vip_customers (customer_id) VALUES (?)');
            $stmt->execute([$customerId]);
        } else {
            $stmt = getDB()->prepare('DELETE FROM vip_customers WHERE customer_id = ?');
            $stmt->execute([$customerId]);
        }
    }
}
