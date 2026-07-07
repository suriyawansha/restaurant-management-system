<?php

class CustomerController
{
    public static function home(): void
    {
        $popular = Order::getPopularHeap(5);
        $menu = array_slice(Menu::all(), 0, 4);
        require BASE_PATH . '/views/customer/home.php';
    }

    public static function menu(): void
    {
        $items = Menu::getLinkedList()->traverse();
        $categories = Menu::categories();
        require BASE_PATH . '/views/customer/menu.php';
    }

    public static function search(): void
    {
        $term = trim($_GET['q'] ?? $_POST['q'] ?? '');
        $results = $term !== '' ? Menu::search($term) : [];
        require BASE_PATH . '/views/customer/search.php';
    }

    public static function cart(): void
    {
        require BASE_PATH . '/views/customer/cart.php';
    }

    public static function addToCart(): void
    {
        $itemId = (int) ($_POST['item_id'] ?? 0);
        $item = Menu::findById($itemId);
        if (!$item) {
            flash('error', 'Item not found.');
            redirect('/menu.php');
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
                'image' => $item['image'],
                'quantity' => 1,
            ];
        }
        setCart($cart);
        flash('success', $item['item_name'] . ' added to cart.');
        $redirect = $_POST['redirect'] ?? '/menu.php';
        redirect($redirect);
    }

    public static function updateCart(): void
    {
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
        redirect('/cart.php');
    }

    public static function removeFromCart(): void
    {
        $id = (string) ($_POST['item_id'] ?? $_GET['item_id'] ?? '');
        $cart = getCart();
        unset($cart[$id]);
        setCart($cart);
        redirect('/cart.php');
    }

    public static function checkout(): void
    {
        if (empty(getCart())) {
            flash('error', 'Your cart is empty.');
            redirect('/cart.php');
        }
        require BASE_PATH . '/views/customer/checkout.php';
    }

    public static function placeOrder(): void
    {
        if (empty(getCart())) {
            flash('error', 'Your cart is empty.');
            redirect('/cart.php');
        }
        $customerId = $_SESSION['customer_id'] ?? null;
        if (!$customerId && isLoggedIn()) {
            $c = Customer::findByUserId($_SESSION['user_id']);
            $customerId = $c['customer_id'] ?? null;
        }
        if (!$customerId) {
            $name = trim($_POST['customer_name'] ?? 'Guest');
            $phone = trim($_POST['phone'] ?? '');
            $stmt = getDB()->prepare('INSERT INTO customers (customer_name, phone) VALUES (?, ?)');
            $stmt->execute([$name, $phone]);
            $customerId = (int) getDB()->lastInsertId();
        }
        $customer = Customer::findById($customerId);
        $isVip = (bool) ($customer['is_vip'] ?? false);
        $orderId = Order::placeOrder($customerId, getCart(), $isVip);
        setCart([]);
        $_SESSION['last_order_id'] = $orderId;
        redirect('/order-confirmation.php?id=' . $orderId);
    }

    public static function orderConfirmation(): void
    {
        $orderId = (int) ($_GET['id'] ?? $_SESSION['last_order_id'] ?? 0);
        $order = Order::findById($orderId);
        if (!$order) {
            redirect('/index.php');
        }
        $waiting = Order::getWaitingTime($orderId);
        require BASE_PATH . '/views/customer/order-confirmation.php';
    }

    public static function queueStatus(): void
    {
        $orderId = (int) ($_GET['order_id'] ?? $_SESSION['last_order_id'] ?? 0);
        $order = $orderId ? Order::findById($orderId) : null;
        $waiting = $order ? Order::getWaitingTime($orderId) : null;
        $queue = Order::getQueue()->toArray();
        require BASE_PATH . '/views/customer/queue-status.php';
    }
}
