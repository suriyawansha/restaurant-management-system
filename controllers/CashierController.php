<?php

class CashierController
{
    public static function dashboard(): void
    {
        requireRole('cashier', 'admin');
        $stats = [
            'orders_today' => Order::ordersTodayCount(),
            'active_tables' => RestaurantTable::countByStatus('Occupied') + RestaurantTable::countByStatus('Reserved'),
            'available_tables' => RestaurantTable::countByStatus('Available'),
            'revenue_today' => Order::dailyRevenue(),
            'pending_orders' => Order::pendingCount(),
            'estimated_wait' => estimatedWaitMinutes(),
        ];
        $departures = TableDeparture::pending();
        $incomingOrders = CustomerOrder::awaitingCashier();
        require BASE_PATH . '/views/cashier/dashboard.php';
    }

    public static function reviewOrder(): void
    {
        requireRole('cashier', 'admin');
        $id = (int) ($_GET['id'] ?? $_POST['customer_order_id'] ?? 0);
        $order = CustomerOrder::findById($id);
        if (!$order) {
            flash('error', 'Order not found.');
            redirect('/cashier/dashboard.php');
        }
        CustomerOrder::markReviewing($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            if ($action === 'update') {
                self::handleReviewUpdate($id);
                $order = CustomerOrder::findById($id);
            } elseif ($action === 'pay') {
                self::handleReviewPayment($id);
                return;
            }
        }

        $menu = Menu::getLinkedList()->traverse();
        $tables = RestaurantTable::all();
        $subtotal = (float) $order['total_amount'];
        $vipDiscountPercent = Order::getVipDiscountPercent();
        require BASE_PATH . '/views/cashier/review-order.php';
    }

    public static function apiLookupCustomer(): void
    {
        requireRole('cashier', 'admin');
        $phone = trim($_GET['phone'] ?? '');
        if ($phone === '') {
            jsonResponse(['found' => false]);
        }
        $customer = Customer::findByPhone($phone);
        if (!$customer) {
            jsonResponse(['found' => false]);
        }
        jsonResponse([
            'found' => true,
            'customer_name' => $customer['customer_name'],
            'is_vip' => (bool) ($customer['is_vip'] ?? false),
            'discount_percent' => Order::getVipDiscountPercent(),
        ]);
    }

    private static function handleReviewUpdate(int $id): void
    {
        $tableId = (int) ($_POST['table_id'] ?? 0);
        $items = [];
        foreach ($_POST['qty'] ?? [] as $itemId => $qty) {
            $qty = (int) $qty;
            if ($qty > 0) {
                $items[] = ['item_id' => (int) $itemId, 'quantity' => $qty];
            }
        }
        $newItem = (int) ($_POST['new_item'] ?? 0);
        if ($newItem > 0) {
            $found = false;
            foreach ($items as &$it) {
                if ($it['item_id'] === $newItem) { $it['quantity']++; $found = true; break; }
            }
            unset($it);
            if (!$found) {
                $items[] = ['item_id' => $newItem, 'quantity' => 1];
            }
        }
        try {
            CustomerOrder::updateOrder($id, $tableId, $items);
            flash('success', 'Order updated.');
        } catch (Exception $e) {
            flash('error', $e->getMessage());
        }
        redirect('/cashier/review-order.php?id=' . $id);
    }

    private static function handleReviewPayment(int $id): void
    {
        $phone = trim($_POST['customer_phone'] ?? '');
        $name = trim($_POST['customer_name'] ?? '');
        $method = trim($_POST['payment_method'] ?? 'Cash');
        if ($phone === '') {
            flash('error', 'Customer phone number is required.');
            redirect('/cashier/review-order.php?id=' . $id);
        }
        try {
            $cashierId = (int) currentUser()['id'];
            $orderId = CustomerOrder::finalize($id, $cashierId, $phone, $name ?: null, $method);
            flash('success', 'Payment confirmed. Order sent to kitchen queue.');
            redirect('/cashier/receipt.php?id=' . $orderId);
        } catch (Exception $e) {
            flash('error', $e->getMessage());
            redirect('/cashier/review-order.php?id=' . $id);
        }
    }

    public static function newOrder(): void
    {
        requireRole('cashier', 'admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'confirm') {
            self::handleConfirmOrder();
        }
        $draft = getOrderDraft();
        $tables = RestaurantTable::available();
        if ($draft['table_id'] && !in_array((int) $draft['table_id'], array_column($tables, 'table_id'), true)) {
            $selected = RestaurantTable::findById((int) $draft['table_id']);
            if ($selected) {
                array_unshift($tables, $selected);
            }
        }
        $menu = Menu::all();
        $nextRef = orderRef((int) getDB()->query('SELECT COALESCE(MAX(order_id), 0) + 1 FROM orders')->fetchColumn());
        require BASE_PATH . '/views/cashier/new-order.php';
    }

    private static function handleConfirmOrder(): void
    {
        $cart = getCart();
        if (empty($cart)) {
            flash('error', 'Please add at least one food item.');
            return;
        }
        setOrderDraft([
            'customer_name' => $_POST['customer_name'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'table_id' => $_POST['table_id'] ?? '',
        ]);
        $tableId = (int) ($_POST['table_id'] ?? 0);
        $customerName = trim($_POST['customer_name'] ?? '');
        if ($tableId <= 0 || $customerName === '') {
            flash('error', 'Customer name and table are required.');
            return;
        }
        try {
            $cashierId = (int) currentUser()['id'];
            $orderId = Order::placeCashierOrder($cashierId, $tableId, $customerName, $cart, trim($_POST['phone'] ?? '') ?: null);
            clearCart();
            clearOrderDraft();
            redirect('/cashier/receipt.php?id=' . $orderId);
        } catch (Exception $e) {
            flash('error', $e->getMessage());
        }
    }

    public static function receipt(): void
    {
        requireRole('cashier', 'admin');
        $orderId = (int) ($_GET['id'] ?? 0);
        $order = Order::findById($orderId);
        if (!$order) {
            redirect('/cashier/dashboard.php');
        }
        require BASE_PATH . '/views/cashier/receipt.php';
    }

    public static function payment(): void
    {
        requireRole('cashier', 'admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/cashier/dashboard.php');
        }
        $orderId = (int) ($_POST['order_id'] ?? 0);
        $method = trim($_POST['payment_method'] ?? 'Cash');
        if ($orderId > 0) {
            Order::acceptPayment($orderId, $method);
            flash('success', 'Payment recorded successfully.');
        }
        redirect('/cashier/receipt.php?id=' . $orderId);
    }

    public static function tables(): void
    {
        requireRole('cashier', 'admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            self::handleTablePost();
        }
        $tables = RestaurantTable::all();
        $departures = TableDeparture::pending();
        require BASE_PATH . '/views/cashier/tables.php';
    }

    private static function handleTablePost(): void
    {
        $action = $_POST['action'] ?? '';
        $tableId = (int) ($_POST['table_id'] ?? 0);
        if ($tableId <= 0) {
            return;
        }
        if ($action === 'set_status') {
            $status = $_POST['status'] ?? 'Available';
            RestaurantTable::updateStatus($tableId, $status);
            flash('success', 'Table status updated.');
        } elseif ($action === 'customer_left') {
            TableDeparture::acknowledgeByTable($tableId);
            flash('success', 'Table marked as available.');
        }
        redirect('/cashier/tables.php');
    }

    public static function acknowledgeDeparture(): void
    {
        requireRole('cashier', 'admin');
        $id = (int) ($_POST['notification_id'] ?? 0);
        if ($id > 0) {
            TableDeparture::acknowledge($id, true);
            flash('success', 'Customer departure acknowledged. Table is now available.');
        }
        redirect('/cashier/dashboard.php');
    }

    public static function addToCart(): void
    {
        requireRole('cashier', 'admin');
        $itemId = (int) ($_POST['item_id'] ?? $_GET['item_id'] ?? 0);
        $item = Menu::findById($itemId);
        if (!$item) {
            flash('error', 'Item not found.');
            redirect('/cashier/new-order.php');
        }
        $cart = getCart();
        $key = (string) $itemId;
        if (isset($cart[$key])) {
            $cart[$key]['quantity']++;
        } else {
            $cart[$key] = [
                'item_id' => $itemId,
                'item_name' => $item['item_name'],
                'price' => (float) $item['price'],
                'quantity' => 1,
            ];
        }
        setCart($cart);
        if (isset($_POST['customer_name']) || isset($_POST['table_id']) || isset($_POST['phone'])) {
            setOrderDraft([
                'customer_name' => $_POST['customer_name'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'table_id' => $_POST['table_id'] ?? '',
            ]);
        }
        flash('success', $item['item_name'] . ' added to order.');
        redirect($_POST['redirect'] ?? '/cashier/new-order.php');
    }

    public static function updateCart(): void
    {
        requireRole('cashier', 'admin');
        $cart = getCart();
        foreach ($_POST['qty'] ?? [] as $id => $qty) {
            $qty = (int) $qty;
            if ($qty <= 0) {
                unset($cart[$id]);
            } elseif (isset($cart[$id])) {
                $cart[$id]['quantity'] = $qty;
            }
        }
        setCart($cart);
        redirect('/cashier/new-order.php');
    }

    public static function removeFromCart(): void
    {
        requireRole('cashier', 'admin');
        $id = (string) ($_POST['item_id'] ?? $_GET['item_id'] ?? '');
        $cart = getCart();
        unset($cart[$id]);
        setCart($cart);
        redirect('/cashier/new-order.php');
    }

    public static function resetCart(): void
    {
        requireRole('cashier', 'admin');
        clearCart();
        redirect('/cashier/new-order.php');
    }
}
