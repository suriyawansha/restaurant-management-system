<?php

class AdminController
{
    public static function dashboard(): void
    {
        requireRole('admin');
        $stats = [
            'customers' => Customer::count(),
            'orders' => Order::totalOrders(),
            'revenue' => Order::dailyRevenue(),
            'menu_items' => Menu::count(),
            'tables' => RestaurantTable::count(),
            'active_tables' => RestaurantTable::activeCount(),
        ];
        $popular = Order::getPopularHeap(5);
        $salesDaily = Order::salesReport('daily');
        require BASE_PATH . '/views/admin/dashboard.php';
    }

    public static function menuManagement(): void
    {
        requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            self::handleMenuPost();
        }
        $list = Menu::getLinkedList();
        $items = $list->traverse();
        require BASE_PATH . '/views/admin/menu.php';
    }

    private static function handleMenuPost(): void
    {
        $action = $_POST['action'] ?? '';
        try {
            if ($action === 'add') {
                $image = 'default-food.jpg';
                if (!empty($_FILES['image_file']['name'])) {
                    $image = uploadMenuImage($_FILES['image_file']);
                }
                Menu::add([
                    'item_name' => $_POST['item_name'],
                    'description' => $_POST['description'],
                    'category' => $_POST['category'],
                    'price' => (float) $_POST['price'],
                    'image' => $image,
                ]);
                flash('success', 'Menu item added successfully.');
            } elseif ($action === 'edit') {
                $id = (int) $_POST['item_id'];
                $existing = Menu::findById($id);
                if (!$existing) {
                    throw new InvalidArgumentException('Menu item not found.');
                }
                $image = $existing['image'] ?? 'default-food.jpg';
                if (!empty($_FILES['image_file']['name'])) {
                    $image = uploadMenuImage($_FILES['image_file']);
                    deleteMenuImageFile($existing['image'] ?? null);
                }
                Menu::update($id, [
                    'item_name' => $_POST['item_name'],
                    'description' => $_POST['description'],
                    'category' => $_POST['category'],
                    'price' => (float) $_POST['price'],
                    'image' => $image,
                    'is_available' => isset($_POST['is_available']) ? 1 : 0,
                ]);
                flash('success', 'Menu item updated successfully.');
            } elseif ($action === 'delete') {
                $id = (int) $_POST['item_id'];
                $existing = Menu::findById($id);
                if ($existing) {
                    deleteMenuImageFile($existing['image'] ?? null);
                }
                Menu::delete($id);
                flash('success', 'Menu item removed successfully.');
            }
        } catch (Exception $e) {
            flash('error', $e->getMessage());
        }
        redirect('/admin/menu.php');
    }

    public static function tables(): void
    {
        requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            self::handleTablePost();
        }
        $tables = RestaurantTable::all();
        require BASE_PATH . '/views/admin/tables.php';
    }

    private static function handleTablePost(): void
    {
        $action = $_POST['action'] ?? '';
        if ($action === 'add') {
            RestaurantTable::create([
                'table_number' => trim($_POST['table_number']),
                'capacity' => (int) $_POST['capacity'],
                'status' => $_POST['status'] ?? 'Available',
            ]);
            flash('success', 'Table added successfully.');
        } elseif ($action === 'edit') {
            RestaurantTable::update((int) $_POST['table_id'], [
                'table_number' => trim($_POST['table_number']),
                'capacity' => (int) $_POST['capacity'],
                'status' => $_POST['status'],
            ]);
            flash('success', 'Table updated successfully.');
        } elseif ($action === 'delete') {
            RestaurantTable::delete((int) $_POST['table_id']);
            flash('success', 'Table removed successfully.');
        }
        redirect('/admin/tables.php');
    }

    public static function cashiers(): void
    {
        requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            self::handleCashierPost();
        }
        $cashiers = User::allByRole('cashier');
        require BASE_PATH . '/views/admin/cashiers.php';
    }

    private static function handleCashierPost(): void
    {
        $action = $_POST['action'] ?? '';
        if ($action === 'add') {
            User::create(
                trim($_POST['full_name']),
                trim($_POST['email']),
                $_POST['password'] ?? 'password',
                'cashier'
            );
            flash('success', 'Cashier account created.');
        } elseif ($action === 'edit') {
            User::update((int) $_POST['user_id'], [
                'full_name' => trim($_POST['full_name']),
                'email' => trim($_POST['email']),
                'password' => $_POST['password'] ?? '',
                'role' => 'cashier',
            ]);
            flash('success', 'Cashier account updated.');
        } elseif ($action === 'delete') {
            User::delete((int) $_POST['user_id']);
            flash('success', 'Cashier account removed.');
        }
        redirect('/admin/cashiers.php');
    }

    public static function customers(): void
    {
        requireRole('admin');
        $customers = Customer::all();
        require BASE_PATH . '/views/admin/customers.php';
    }

    public static function vipManagement(): void
    {
        requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cid = (int) $_POST['customer_id'];
            $vip = ($_POST['set_vip'] ?? '0') === '1';
            Customer::setVip($cid, $vip);
            flash('success', $vip ? 'VIP status granted.' : 'VIP status removed.');
            redirect('/admin/vip.php');
        }
        $customers = Customer::all();
        require BASE_PATH . '/views/admin/vip.php';
    }

    public static function reports(): void
    {
        requireRole('admin');
        $type = $_GET['type'] ?? 'daily';
        $sales = Order::salesReport(in_array($type, ['foods', 'occupancy', 'utilization', 'cashier', 'queue'], true) ? 'daily' : $type);
        $popular = Order::getPopularHeap(10);
        $queuePerf = Order::queuePerformance();
        $occupancy = RestaurantTable::occupancyReport();
        $utilization = RestaurantTable::utilizationReport();
        $cashierPerf = Order::cashierPerformanceReport();
        require BASE_PATH . '/views/admin/reports.php';
    }

    public static function popularFoods(): void
    {
        requireRole('admin');
        $top5 = Order::getPopularHeap(5);
        require BASE_PATH . '/views/admin/popular.php';
    }
}
