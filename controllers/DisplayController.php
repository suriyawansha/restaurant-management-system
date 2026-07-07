<?php

class DisplayController
{
    public static function kiosk(): void
    {
        $popular = Order::getPopularHeap(5);
        $menu = Menu::getLinkedList()->traverse();
        $tables = RestaurantTable::all();
        require BASE_PATH . '/views/display/kiosk.php';
    }

    public static function apiMenu(): void
    {
        $items = Menu::getLinkedList()->traverse();
        jsonResponse(['items' => $items]);
    }

    public static function apiPopular(): void
    {
        jsonResponse(['popular' => Order::getPopularHeap(5)]);
    }

    public static function apiTables(): void
    {
        jsonResponse(['tables' => RestaurantTable::all()]);
    }

    public static function apiEstimatedTime(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?: $_GET;
        $items = $input['items'] ?? [];
        if (is_string($items)) {
            $items = json_decode($items, true) ?: [];
        }
        $avg = Order::getAvgPrepTime();
        $itemCount = Order::countItems($items);
        jsonResponse([
            'item_count' => $itemCount,
            'avg_prep_minutes' => $avg,
            'estimated_minutes' => Order::estimatePrepMinutesFromItems($items),
        ]);
    }

    public static function apiSearch(): void
    {
        $term = trim($_GET['q'] ?? '');
        $results = $term !== '' ? Menu::search($term) : [];
        jsonResponse(['results' => $results, 'count' => count($results)]);
    }

    public static function apiSubmitOrder(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            jsonResponse(['error' => 'Method not allowed'], 405);
        }
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $tableId = (int) ($input['table_id'] ?? 0);
        $items = $input['items'] ?? [];
        $estimated = Order::estimatePrepMinutesFromItems($items);
        if (isset($input['estimated_time'])) {
            $estimated = (int) $input['estimated_time'];
        }

        try {
            $orderId = CustomerOrder::create($tableId, $items, $estimated);
            jsonResponse(['success' => true, 'order_id' => $orderId, 'message' => 'Order sent to cashier!']);
        } catch (Exception $e) {
            jsonResponse(['error' => $e->getMessage()], 400);
        }
    }

    public static function apiPendingOrders(): void
    {
        requireRole('cashier', 'admin');
        $orders = CustomerOrder::awaitingCashier();
        foreach ($orders as &$o) {
            $o['items'] = CustomerOrder::getItems((int) $o['order_id']);
            $o['item_count'] = array_sum(array_column($o['items'], 'quantity'));
        }
        jsonResponse(['orders' => $orders, 'count' => count($orders)]);
    }
}
