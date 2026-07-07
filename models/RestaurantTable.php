<?php

class RestaurantTable
{
    public static function all(): array
    {
        return getDB()->query('SELECT * FROM restaurant_tables ORDER BY table_number')->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $stmt = getDB()->prepare('SELECT * FROM restaurant_tables WHERE table_id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function available(): array
    {
        $stmt = getDB()->query("SELECT * FROM restaurant_tables WHERE status = 'Available' ORDER BY table_number");
        return $stmt->fetchAll();
    }

    public static function occupied(): array
    {
        $stmt = getDB()->query("SELECT * FROM restaurant_tables WHERE status = 'Occupied' ORDER BY table_number");
        return $stmt->fetchAll();
    }

    public static function countByStatus(string $status): int
    {
        $stmt = getDB()->prepare('SELECT COUNT(*) FROM restaurant_tables WHERE status = ?');
        $stmt->execute([$status]);
        return (int) $stmt->fetchColumn();
    }

    public static function activeCount(): int
    {
        return self::countByStatus('Occupied') + self::countByStatus('Reserved');
    }

    public static function updateStatus(int $tableId, string $status): bool
    {
        $valid = ['Available', 'Occupied', 'Reserved'];
        if (!in_array($status, $valid, true)) {
            return false;
        }
        $stmt = getDB()->prepare('UPDATE restaurant_tables SET status = ? WHERE table_id = ?');
        return $stmt->execute([$status, $tableId]);
    }

    public static function create(array $data): int
    {
        $stmt = getDB()->prepare('INSERT INTO restaurant_tables (table_number, capacity, status) VALUES (?, ?, ?)');
        $stmt->execute([
            $data['table_number'],
            (int) $data['capacity'],
            $data['status'] ?? 'Available',
        ]);
        return (int) getDB()->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $stmt = getDB()->prepare('UPDATE restaurant_tables SET table_number = ?, capacity = ?, status = ? WHERE table_id = ?');
        return $stmt->execute([
            $data['table_number'],
            (int) $data['capacity'],
            $data['status'],
            $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $stmt = getDB()->prepare('DELETE FROM restaurant_tables WHERE table_id = ?');
        return $stmt->execute([$id]);
    }

    public static function count(): int
    {
        return (int) getDB()->query('SELECT COUNT(*) FROM restaurant_tables')->fetchColumn();
    }

    public static function occupancyReport(): array
    {
        $sql = "SELECT status, COUNT(*) as table_count FROM restaurant_tables GROUP BY status";
        return getDB()->query($sql)->fetchAll();
    }

    public static function utilizationReport(): array
    {
        $sql = "SELECT rt.table_id, rt.table_number, rt.capacity, rt.status,
                COUNT(o.order_id) as total_orders,
                COALESCE(SUM(CASE WHEN o.order_status = 'completed' THEN o.total_amount ELSE 0 END), 0) as revenue
                FROM restaurant_tables rt
                LEFT JOIN orders o ON o.table_id = rt.table_id
                GROUP BY rt.table_id, rt.table_number, rt.capacity, rt.status
                ORDER BY rt.table_number";
        return getDB()->query($sql)->fetchAll();
    }
}
