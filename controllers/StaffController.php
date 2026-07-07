<?php

class StaffController
{
    public static function dashboard(): void
    {
        requireRole('staff', 'admin');
        $queue = Order::getQueue();
        $stats = [
            'pending' => Order::pendingCount(),
            'completed' => Order::completedTodayCount(),
            'queue_length' => $queue->length(),
            'active_tables' => RestaurantTable::countByStatus('Occupied') + RestaurantTable::countByStatus('Reserved'),
            'estimated_wait' => estimatedWaitMinutes(),
        ];
        $orders = Order::activeOrders();
        $queueData = $queue->toArray();
        require BASE_PATH . '/views/staff/dashboard.php';
    }

    public static function orderQueue(): void
    {
        requireRole('staff', 'admin');
        $queue = Order::getQueue()->toArray();
        require BASE_PATH . '/views/staff/order-queue.php';
    }

    public static function processOrder(): void
    {
        requireRole('staff', 'admin');
        if (isset($_POST['process_next'])) {
            $order = Order::processNext();
            flash('success', $order ? 'Processing ' . ($order['order_ref'] ?? '#' . $order['order_id']) : 'No orders in queue.');
        } elseif ($id = (int) ($_POST['order_id'] ?? 0)) {
            $status = $_POST['status'] ?? 'preparing';
            Order::updateStatus($id, $status);
            flash('success', 'Order updated to ' . $status);
        }
        redirect('/staff/order-queue.php');
    }

    public static function tables(): void
    {
        requireRole('staff', 'admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'notify_departure') {
            $tableId = (int) ($_POST['table_id'] ?? 0);
            if ($tableId > 0) {
                TableDeparture::notify($tableId, (int) currentUser()['id']);
                flash('success', 'Cashier has been notified that the customer left.');
            }
            redirect('/staff/tables.php');
        }
        $tables = RestaurantTable::all();
        require BASE_PATH . '/views/staff/tables.php';
    }
}
