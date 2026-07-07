<?php

class TableDeparture
{
    public static function notify(int $tableId, int $staffId): int
    {
        $existing = getDB()->prepare("SELECT notification_id FROM table_departure_notifications WHERE table_id = ? AND status = 'pending'");
        $existing->execute([$tableId]);
        if ($row = $existing->fetch()) {
            return (int) $row['notification_id'];
        }
        $stmt = getDB()->prepare('INSERT INTO table_departure_notifications (table_id, staff_id) VALUES (?, ?)');
        $stmt->execute([$tableId, $staffId]);
        return (int) getDB()->lastInsertId();
    }

    public static function pending(): array
    {
        $sql = "SELECT n.*, rt.table_number, rt.status as table_status, u.full_name as staff_name
                FROM table_departure_notifications n
                JOIN restaurant_tables rt ON rt.table_id = n.table_id
                JOIN users u ON u.id = n.staff_id
                WHERE n.status = 'pending'
                ORDER BY n.created_at ASC";
        return getDB()->query($sql)->fetchAll();
    }

    public static function acknowledge(int $notificationId, bool $freeTable = true): bool
    {
        $stmt = getDB()->prepare('SELECT table_id FROM table_departure_notifications WHERE notification_id = ? AND status = ?');
        $stmt->execute([$notificationId, 'pending']);
        $row = $stmt->fetch();
        if (!$row) {
            return false;
        }
        getDB()->prepare("UPDATE table_departure_notifications SET status = 'acknowledged' WHERE notification_id = ?")
            ->execute([$notificationId]);
        if ($freeTable) {
            RestaurantTable::updateStatus((int) $row['table_id'], 'Available');
        }
        return true;
    }

    public static function acknowledgeByTable(int $tableId): bool
    {
        $stmt = getDB()->prepare("SELECT notification_id FROM table_departure_notifications WHERE table_id = ? AND status = 'pending' ORDER BY created_at DESC LIMIT 1");
        $stmt->execute([$tableId]);
        $row = $stmt->fetch();
        if (!$row) {
            RestaurantTable::updateStatus($tableId, 'Available');
            return true;
        }
        return self::acknowledge((int) $row['notification_id'], true);
    }
}
