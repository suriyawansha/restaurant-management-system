<?php

class CustomerOrder
{
    public static function create(int $tableId, array $items, int $estimatedTime): int
    {
        if (empty($items)) {
            throw new InvalidArgumentException('Order must contain at least one item.');
        }
        $table = RestaurantTable::findById($tableId);
        if (!$table || $table['status'] !== 'Available') {
            throw new InvalidArgumentException('Selected table is not available.');
        }

        $db = getDB();
        $db->beginTransaction();
        try {
            $total = 0;
            foreach ($items as $item) {
                $menu = Menu::findById((int) $item['item_id']);
                if (!$menu) {
                    throw new InvalidArgumentException('Invalid menu item.');
                }
                $total += (float) $menu['price'] * (int) $item['quantity'];
            }

            $estimated = Order::estimatePrepMinutesFromItems($items);

            $stmt = $db->prepare('INSERT INTO customer_orders (table_id, total_amount, estimated_time, payment_status, order_status) VALUES (?, ?, ?, "pending", "awaiting_cashier")');
            $stmt->execute([$tableId, $total, $estimated]);
            $orderId = (int) $db->lastInsertId();

            $itemStmt = $db->prepare('INSERT INTO customer_order_items (order_id, item_id, quantity, unit_price) VALUES (?, ?, ?, ?)');
            foreach ($items as $item) {
                $menu = Menu::findById((int) $item['item_id']);
                $itemStmt->execute([$orderId, $item['item_id'], $item['quantity'], $menu['price']]);
            }

            RestaurantTable::updateStatus($tableId, 'Reserved');
            $db->commit();
            return $orderId;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public static function findById(int $id): ?array
    {
        $stmt = getDB()->prepare('SELECT co.*, rt.table_number, rt.capacity
            FROM customer_orders co
            JOIN restaurant_tables rt ON rt.table_id = co.table_id
            WHERE co.order_id = ?');
        $stmt->execute([$id]);
        $order = $stmt->fetch();
        if (!$order) {
            return null;
        }
        $order['items'] = self::getItems($id);
        return $order;
    }

    public static function getItems(int $orderId): array
    {
        $sql = 'SELECT coi.*, m.item_name, m.image, m.category
                FROM customer_order_items coi
                JOIN menu_items m ON m.item_id = coi.item_id
                WHERE coi.order_id = ?';
        $stmt = getDB()->prepare($sql);
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public static function awaitingCashier(): array
    {
        $sql = "SELECT co.*, rt.table_number
                FROM customer_orders co
                JOIN restaurant_tables rt ON rt.table_id = co.table_id
                WHERE co.order_status IN ('awaiting_cashier', 'reviewing')
                ORDER BY co.created_at ASC";
        return getDB()->query($sql)->fetchAll();
    }

    public static function markReviewing(int $id): void
    {
        getDB()->prepare("UPDATE customer_orders SET order_status = 'reviewing' WHERE order_id = ? AND order_status = 'awaiting_cashier'")
            ->execute([$id]);
    }

    public static function updateOrder(int $id, int $tableId, array $items): void
    {
        $order = self::findById($id);
        if (!$order || !in_array($order['order_status'], ['awaiting_cashier', 'reviewing'], true)) {
            throw new InvalidArgumentException('Order cannot be edited.');
        }

        $db = getDB();
        $db->beginTransaction();
        try {
            if ((int) $order['table_id'] !== $tableId) {
                $newTable = RestaurantTable::findById($tableId);
                if (!$newTable || $newTable['status'] === 'Occupied'
                    || ($newTable['status'] === 'Reserved' && (int) $order['table_id'] !== $tableId)) {
                    throw new InvalidArgumentException('Selected table is not available.');
                }
                RestaurantTable::updateStatus((int) $order['table_id'], 'Available');
                RestaurantTable::updateStatus($tableId, 'Reserved');
            }

            $total = 0;
            $db->prepare('DELETE FROM customer_order_items WHERE order_id = ?')->execute([$id]);
            $itemStmt = $db->prepare('INSERT INTO customer_order_items (order_id, item_id, quantity, unit_price) VALUES (?, ?, ?, ?)');
            foreach ($items as $item) {
                $menu = Menu::findById((int) $item['item_id']);
                if (!$menu) {
                    continue;
                }
                $qty = max(1, (int) $item['quantity']);
                $itemStmt->execute([$id, $item['item_id'], $qty, $menu['price']]);
                $total += (float) $menu['price'] * $qty;
            }

            $estimated = Order::estimatePrepMinutesFromItems($items);
            $db->prepare('UPDATE customer_orders SET table_id = ?, total_amount = ?, estimated_time = ? WHERE order_id = ?')
                ->execute([$tableId, $total, $estimated, $id]);
            $db->commit();
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public static function finalize(int $customerOrderId, int $cashierId, string $phone, ?string $name, string $paymentMethod): int
    {
        return Order::finalizeFromCustomerOrder($customerOrderId, $cashierId, $phone, $name, $paymentMethod);
    }
}
