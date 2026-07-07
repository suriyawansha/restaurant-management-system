<?php

class Order
{
    public static function getAvgPrepTime(): int
    {
        $stmt = getDB()->query("SELECT setting_value FROM settings WHERE setting_key = 'avg_prep_time_minutes'");
        return (int) ($stmt->fetchColumn() ?: 8);
    }

    public static function getVipDiscountPercent(): int
    {
        $stmt = getDB()->query("SELECT setting_value FROM settings WHERE setting_key = 'vip_discount_percent'");
        return (int) ($stmt->fetchColumn() ?: 20);
    }



    
    public static function countItems(array $items): int
    {
        $count = 0;
        foreach ($items as $item) {
            $count += max(1, (int) ($item['quantity'] ?? 1));
        }
        return $count;
    }

        // public static Queue<Order> getQueue() throws SQLException {

        //     Queue<Order> queue = new LinkedList<>();

        //     String sql =
        //             "SELECT * FROM orders " +
        //             "WHERE order_status IN ('pending','preparing') " +
        //             "ORDER BY is_vip DESC, order_date ASC";

        //     Connection con = DBConnection.getConnection();
        //     PreparedStatement ps = con.prepareStatement(sql);
        //     ResultSet rs = ps.executeQuery();

        //     while(rs.next()) {

        //         Order order = new Order();

        //         order.setOrderId(rs.getInt("order_id"));
        //         order.setVip(rs.getBoolean("is_vip"));
        //         order.setOrderDate(rs.getTimestamp("order_date"));

        //         queue.add(order);
        //     }

        //     return queue;
        // }

    

    /** Preparation time based on total food item quantity in the order. */
    public static function estimatePrepMinutesFromItems(array $items): int
    {
        $count = self::countItems($items);
        return $count > 0 ? $count * self::getAvgPrepTime() : 0;
    }

    public static function kitchenItemCount(): int
    {
        $sql = 'SELECT COALESCE(SUM(oi.quantity), 0)
                FROM order_items oi
                JOIN orders o ON o.order_id = oi.order_id
                WHERE o.order_status IN ("pending", "preparing")';
        return (int) getDB()->query($sql)->fetchColumn();
    }

    public static function kitchenPrepLoadMinutes(): int
    {
        return self::kitchenItemCount() * self::getAvgPrepTime();
    }

    public static function getQueue(): Queue
    {
        $sql = "SELECT o.*, c.customer_name, rt.table_number
                FROM orders o
                JOIN customers c ON c.customer_id = o.customer_id
                LEFT JOIN restaurant_tables rt ON rt.table_id = o.table_id
                WHERE o.order_status IN ('pending', 'preparing')
                ORDER BY o.is_vip DESC, o.order_date ASC";
        $orders = getDB()->query($sql)->fetchAll();
        return Queue::fromPendingOrders($orders);
    }

    public static function pendingCount(): int
    {
        $stmt = getDB()->query("SELECT COUNT(*) FROM orders WHERE order_status IN ('pending', 'preparing')");
        return (int) $stmt->fetchColumn();
    }

    public static function awaitingCashierCount(?int $excludeCustomerOrderId = null): int
    {
        $sql = "SELECT COUNT(*) FROM customer_orders WHERE order_status IN ('awaiting_cashier', 'reviewing')";
        if ($excludeCustomerOrderId !== null) {
            $sql .= ' AND order_id != ' . (int) $excludeCustomerOrderId;
        }
        return (int) getDB()->query($sql)->fetchColumn();
    }

    /** @deprecated Use estimatePrepMinutesFromItems() for customer-facing prep time. */
    public static function estimateWaitMinutes(bool $includeNewOrder = false, ?int $excludeCustomerOrderId = null): int
    {
        $queueSize = self::pendingCount() + self::awaitingCashierCount($excludeCustomerOrderId);
        if ($includeNewOrder) {
            $queueSize++;
        }
        return $queueSize * self::getAvgPrepTime();
    }

    public static function completedCount(): int
    {
        $stmt = getDB()->query("SELECT COUNT(*) FROM orders WHERE order_status = 'completed'");
        return (int) $stmt->fetchColumn();
    }

    public static function completedTodayCount(): int
    {
        $stmt = getDB()->query("SELECT COUNT(*) FROM orders WHERE order_status = 'completed' AND DATE(order_date) = CURDATE()");
        return (int) $stmt->fetchColumn();
    }

    public static function ordersTodayCount(): int
    {
        $stmt = getDB()->query('SELECT COUNT(*) FROM orders WHERE DATE(order_date) = CURDATE()');
        return (int) $stmt->fetchColumn();
    }

    public static function vipPendingCount(): int
    {
        $stmt = getDB()->query("SELECT COUNT(*) FROM orders WHERE is_vip = 1 AND order_status IN ('pending', 'preparing')");
        return (int) $stmt->fetchColumn();
    }

    public static function placeCashierOrder(int $cashierId, int $tableId, string $customerName, array $cart, ?string $phone = null): int
    {
        if (empty($cart)) {
            throw new InvalidArgumentException('Order must contain at least one item.');
        }
        $table = RestaurantTable::findById($tableId);
        if (!$table || $table['status'] !== 'Available') {
            throw new InvalidArgumentException('Selected table is not available.');
        }

        $customerId = Customer::findOrCreateWalkIn($customerName, $phone);
        $customer = Customer::findById($customerId);
        $isVip = (bool) ($customer['is_vip'] ?? false);

        $db = getDB();
        $db->beginTransaction();
        try {
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }
            $stmt = $db->prepare('INSERT INTO orders (customer_id, table_id, cashier_id, total_amount, order_status, payment_status, is_vip) VALUES (?, ?, ?, ?, "pending", "pending", ?)');
            $stmt->execute([$customerId, $tableId, $cashierId, $total, $isVip ? 1 : 0]);
            $orderId = (int) $db->lastInsertId();
            $ref = orderRef($orderId);
            $db->prepare('UPDATE orders SET order_ref = ? WHERE order_id = ?')->execute([$ref, $orderId]);

            $itemStmt = $db->prepare('INSERT INTO order_items (order_id, item_id, quantity, unit_price) VALUES (?, ?, ?, ?)');
            foreach ($cart as $item) {
                $itemStmt->execute([$orderId, $item['item_id'], $item['quantity'], $item['price']]);
            }

            RestaurantTable::updateStatus($tableId, 'Occupied');
            $db->commit();
            return $orderId;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public static function acceptPayment(int $orderId, string $method): bool
    {
        $stmt = getDB()->prepare("UPDATE orders SET payment_status = 'paid', payment_method = ? WHERE order_id = ?");
        $ok = $stmt->execute([$method, $orderId]);
        if ($ok) {
            self::enqueueToKitchen($orderId);
        }
        return $ok;
    }

    public static function enqueueToKitchen(int $orderId): void
    {
        $check = getDB()->prepare('SELECT log_id FROM queue_log WHERE order_id = ? AND action = "enqueue" LIMIT 1');
        $check->execute([$orderId]);
        if ($check->fetch()) {
            return;
        }
        getDB()->prepare('INSERT INTO queue_log (order_id, action) VALUES (?, "enqueue")')->execute([$orderId]);
        self::updateQueuePositions();
    }

        // public static void enqueueToKitchen(int orderId)
        //         throws SQLException {

        //     Connection con = DBConnection.getConnection();

        //     String checkSql =
        //             "SELECT log_id FROM queue_log " +
        //             "WHERE order_id=? AND action='enqueue' LIMIT 1";

        //     PreparedStatement check =
        //             con.prepareStatement(checkSql);

        //     check.setInt(1, orderId);

        //     ResultSet rs = check.executeQuery();

        //     if(rs.next()) {
        //         return;
        //     }

        //     String insertSql =
        //             "INSERT INTO queue_log(order_id,action) " +
        //             "VALUES(?,'enqueue')";

        //     PreparedStatement insert =
        //             con.prepareStatement(insertSql);

        //     insert.setInt(1, orderId);
        //     insert.executeUpdate();

        //     updateQueuePositions();
        // }


    public static function finalizeFromCustomerOrder(int $customerOrderId, int $cashierId, string $phone, ?string $name, string $paymentMethod): int
    {
        $co = CustomerOrder::findById($customerOrderId);
        if (!$co || !in_array($co['order_status'], ['awaiting_cashier', 'reviewing'], true)) {
            throw new InvalidArgumentException('Customer order is not available for payment.');
        }
        if (empty($co['items'])) {
            throw new InvalidArgumentException('Order has no items.');
        }

        $phone = trim($phone);
        $customerName = trim($name ?? '') ?: ($phone ?: 'Walk-in Guest');
        $existing = $phone !== '' ? Customer::findByPhone($phone) : null;
        $customerId = $existing
            ? (int) $existing['customer_id']
            : Customer::findOrCreateWalkIn($customerName, $phone);
        $customer = Customer::findById($customerId);
        $isVip = (bool) ($customer['is_vip'] ?? false);

        $subtotal = (float) $co['total_amount'];
        $discountPercent = $isVip ? self::getVipDiscountPercent() : 0;
        $discountAmount = $discountPercent > 0 ? round($subtotal * $discountPercent / 100, 2) : 0.0;
        $finalTotal = round($subtotal - $discountAmount, 2);

        $db = getDB();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare('INSERT INTO orders (customer_id, table_id, cashier_id, total_amount, order_status, payment_status, payment_method, is_vip) VALUES (?, ?, ?, ?, "pending", "paid", ?, ?)');
            $stmt->execute([
                $customerId,
                $co['table_id'],
                $cashierId,
                $finalTotal,
                $paymentMethod,
                $isVip ? 1 : 0,
            ]);
            $orderId = (int) $db->lastInsertId();
            $ref = orderRef($orderId);
            $db->prepare('UPDATE orders SET order_ref = ? WHERE order_id = ?')->execute([$ref, $orderId]);


            //Insert Order to Queue

            $itemStmt = $db->prepare('INSERT INTO order_items (order_id, item_id, quantity, unit_price) VALUES (?, ?, ?, ?)');
            foreach ($co['items'] as $item) {
                $itemStmt->execute([$orderId, $item['item_id'], $item['quantity'], $item['unit_price']]);
                self::incrementPopular((int) $item['item_id'], (int) $item['quantity']);
            }

            // PreparedStatement ps =
            //         con.prepareStatement(
            //         "INSERT INTO queue_log(order_id,action) " +
            //         "VALUES(?,'enqueue')");

            // ps.setInt(1, orderId);
            // ps.executeUpdate();

            // updateQueuePositions();


            $db->prepare('INSERT INTO queue_log (order_id, action) VALUES (?, "enqueue")')->execute([$orderId]);
            RestaurantTable::updateStatus((int) $co['table_id'], 'Occupied');
            self::updateQueuePositions();

            $db->prepare('UPDATE customer_orders SET customer_phone = ?, customer_name = ?, payment_status = "paid", order_status = "confirmed", final_order_id = ? WHERE order_id = ?')
                ->execute([trim($phone), trim($name ?? ''), $orderId, $customerOrderId]);

            $db->commit();
            return $orderId;
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    private static function incrementPopular(int $itemId, int $qty): void
    {
        $stmt = getDB()->prepare('UPDATE popular_foods SET total_orders = total_orders + ? WHERE item_id = ?');
        $stmt->execute([$qty, $itemId]);
        if ($stmt->rowCount() === 0) {
            getDB()->prepare('INSERT INTO popular_foods (item_id, total_orders) VALUES (?, ?)')->execute([$itemId, $qty]);
        }
    }

    public static function updateQueuePositions(): void
    {
        $queue = self::getQueue();
        $all = $queue->toArray()['all'];
        $pos = 1;
        foreach ($all as $order) {
            $stmt = getDB()->prepare('UPDATE orders SET queue_position = ? WHERE order_id = ?');
            $stmt->execute([$pos++, $order['order_id']]);
        }
    }

        // public static void updateQueuePositions()
        //         throws SQLException {

        //     Queue<Order> queue = getQueue();

        //     Connection con = DBConnection.getConnection();

        //     int position = 1;

        //     for(Order order : queue) {

        //         PreparedStatement ps =
        //                 con.prepareStatement(
        //                 "UPDATE orders " +
        //                 "SET queue_position=? " +
        //                 "WHERE order_id=?");

        //         ps.setInt(1, position++);
        //         ps.setInt(2, order.getOrderId());

        //         ps.executeUpdate();
        //     }
        // }


    public static function getWaitingTime(int $orderId): array
    {
        $items = self::getItems($orderId);
        $itemCount = self::countItems($items);
        $avgPrep = self::getAvgPrepTime();
        return [
            'item_count' => $itemCount,
            'avg_prep_minutes' => $avgPrep,
            'estimated_minutes' => self::estimatePrepMinutesFromItems($items),
        ];
    }

    public static function findById(int $id): ?array
    {
        $stmt = getDB()->prepare('SELECT o.*, c.customer_name, c.phone, rt.table_number, rt.table_id,
            u.full_name as cashier_name
            FROM orders o
            JOIN customers c ON c.customer_id = o.customer_id
            LEFT JOIN restaurant_tables rt ON rt.table_id = o.table_id
            LEFT JOIN users u ON u.id = o.cashier_id
            WHERE o.order_id = ?');
        $stmt->execute([$id]);
        $order = $stmt->fetch();
        if (!$order) {
            return null;
        }
        $items = getDB()->prepare('SELECT oi.*, m.item_name FROM order_items oi JOIN menu_items m ON m.item_id = oi.item_id WHERE oi.order_id = ?');
        $items->execute([$id]);
        $order['items'] = $items->fetchAll();
        if (empty($order['order_ref'])) {
            $order['order_ref'] = orderRef($id);
        }
        return $order;
    }

    public static function getItems(int $orderId): array
    {
        $stmt = getDB()->prepare('SELECT oi.*, m.item_name, m.image FROM order_items oi JOIN menu_items m ON m.item_id = oi.item_id WHERE oi.order_id = ?');
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public static function activeOrders(): array
    {
        $sql = "SELECT o.*, c.customer_name, rt.table_number
                FROM orders o
                JOIN customers c ON c.customer_id = o.customer_id
                LEFT JOIN restaurant_tables rt ON rt.table_id = o.table_id
                WHERE o.order_status IN ('pending', 'preparing', 'ready')
                ORDER BY o.is_vip DESC, o.order_date ASC";
        return getDB()->query($sql)->fetchAll();
    }

    public static function processNext(): ?array
    {
        $queue = self::getQueue();
        $next = $queue->dequeue();
        if (!$next) {
            return null;
        }
        $orderId = $next['order_id'];
        getDB()->prepare("UPDATE orders SET order_status = 'preparing' WHERE order_id = ?")->execute([$orderId]);
        getDB()->prepare('INSERT INTO queue_log (order_id, action) VALUES (?, "dequeue")')->execute([$orderId]);
        self::updateQueuePositions();
        return self::findById($orderId);
    }

        // public static Order processNext()
        //         throws SQLException {

        //     Queue<Order> queue = getQueue();

        //     Order next = queue.poll();

        //     if(next == null) {
        //         return null;
        //     }

        //     int orderId = next.getOrderId();

        //     Connection con = DBConnection.getConnection();

        //     PreparedStatement ps =
        //             con.prepareStatement(
        //             "UPDATE orders " +
        //             "SET order_status='preparing' " +
        //             "WHERE order_id=?");

        //     ps.setInt(1, orderId);
        //     ps.executeUpdate();

        //     PreparedStatement log =
        //             con.prepareStatement(
        //             "INSERT INTO queue_log(order_id,action) " +
        //             "VALUES(?,'dequeue')");

        //     log.setInt(1, orderId);
        //     log.executeUpdate();

        //     updateQueuePositions();

        //     return next;
        // }


    public static function updateStatus(int $orderId, string $status): bool
    {
        $valid = ['pending', 'preparing', 'ready', 'completed', 'cancelled'];
        if (!in_array($status, $valid, true)) {
            return false;
        }
        if ($status === 'completed') {
            $stmt = getDB()->prepare('UPDATE orders SET order_status = ?, completed_at = NOW() WHERE order_id = ?');
        } else {
            $stmt = getDB()->prepare('UPDATE orders SET order_status = ? WHERE order_id = ?');
        }
        $ok = $stmt->execute([$status, $orderId]);
        if ($status === 'completed') {
            getDB()->prepare('INSERT INTO queue_log (order_id, action) VALUES (?, "dequeue")')->execute([$orderId]);
        }
        self::updateQueuePositions();
        return $ok;
    }

    public static function totalOrders(): int
    {
        return (int) getDB()->query('SELECT COUNT(*) FROM orders')->fetchColumn();
    }

    public static function dailyRevenue(?string $date = null): float
    {
        $date = $date ?? date('Y-m-d');
        $stmt = getDB()->prepare("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE DATE(order_date) = ? AND payment_status = 'paid'");
        $stmt->execute([$date]);
        return (float) $stmt->fetchColumn();
    }

    public static function salesReport(string $period): array
    {
        $formats = [
            'daily' => '%Y-%m-%d',
            'weekly' => '%Y-%u',
            'monthly' => '%Y-%m',
        ];
        $fmt = $formats[$period] ?? $formats['daily'];
        $sql = "SELECT DATE_FORMAT(order_date, '$fmt') as period_label,
                COUNT(*) as order_count,
                SUM(total_amount) as revenue
                FROM orders WHERE payment_status = 'paid'
                GROUP BY period_label ORDER BY period_label DESC LIMIT 30";
        return getDB()->query($sql)->fetchAll();
    }

    public static function queuePerformance(): array
    {
        $sql = "SELECT DATE(logged_at) as day,
                SUM(action = 'enqueue') as enqueued,
                SUM(action = 'dequeue') as dequeued
                FROM queue_log GROUP BY DATE(logged_at) ORDER BY day DESC LIMIT 14";
        return getDB()->query($sql)->fetchAll();
    }

    public static function cashierPerformanceReport(): array
    {
        $sql = "SELECT u.id, u.full_name,
                COUNT(o.order_id) as total_orders,
                COALESCE(SUM(CASE WHEN o.payment_status = 'paid' THEN o.total_amount ELSE 0 END), 0) as total_revenue,
                SUM(CASE WHEN DATE(o.order_date) = CURDATE() THEN 1 ELSE 0 END) as orders_today
                FROM users u
                LEFT JOIN orders o ON o.cashier_id = u.id
                WHERE u.role = 'cashier'
                GROUP BY u.id, u.full_name
                ORDER BY total_revenue DESC";
        return getDB()->query($sql)->fetchAll();
    }

    
    /////Max Heap - populaar
    
    public static function getPopularHeap(int $top = 5): array
    {
        $sql = 'SELECT pf.item_id, pf.total_orders, m.item_name, m.price, m.category, m.image
                FROM popular_foods pf JOIN menu_items m ON m.item_id = pf.item_id';
        $rows = getDB()->query($sql)->fetchAll();
        $heap = Heap::fromPopularFoods($rows);
        $topItems = $heap->getTop($top);
        $rank = 1;
        foreach ($topItems as &$item) {
            $item['rank'] = $rank++;
        }
        return $topItems;
    }
        // public static List<PopularFood>
        // getPopularHeap(int top)
        //         throws SQLException {

        //     String sql =
        //         "SELECT pf.item_id, " +
        //         "pf.total_orders, " +
        //         "m.item_name, " +
        //         "m.price, " +
        //         "m.category, " +
        //         "m.image " +
        //         "FROM popular_foods pf " +
        //         "JOIN menu_items m " +
        //         "ON m.item_id = pf.item_id";

        //     Connection con =
        //         DBConnection.getConnection();

        //     PreparedStatement ps =
        //         con.prepareStatement(sql);

        //     ResultSet rs =
        //         ps.executeQuery();

        //     MaxHeap heap =
        //         new MaxHeap();

        //     while(rs.next()) {

        //         PopularFood food =
        //             new PopularFood();

        //         food.setItemId(
        //             rs.getInt("item_id"));

        //         food.setItemName(
        //             rs.getString("item_name"));

        //         food.setTotalOrders(
        //             rs.getInt("total_orders"));

        //         food.setPrice(
        //             rs.getDouble("price"));

        //         heap.insert(food);
        //     }

        //     List<PopularFood> result =
        //         heap.getTop(top);

        //     int rank = 1;

        //     for(PopularFood f : result) {
        //         f.setRank(rank++);
        //     }

        //     return result;
        // }



}
        //FIFO + VIP Priority

        // PriorityQueue<Order> kitchenQueue =
        //         new PriorityQueue<>((o1, o2) -> {

        //     // VIP first
        //     if(o1.isVip() && !o2.isVip())
        //         return -1;

        //     if(!o1.isVip() && o2.isVip())
        //         return 1;

        //     // FIFO
        //     return o1.getOrderDate()
        //             .compareTo(o2.getOrderDate());
        // });