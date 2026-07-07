<?php

function redirect(string $path): void
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function redirectByRole(): void
{
    if (!isLoggedIn()) {
        redirect('/login.php');
    }
    $role = currentUser()['role'] ?? '';
    match ($role) {
        'admin' => redirect('/admin/dashboard.php'),
        'staff' => redirect('/staff/dashboard.php'),
        'cashier' => redirect('/cashier/dashboard.php'),
        default => redirect('/login.php'),
    };
}

function requireRole(string ...$roles): void
{
    if (!isLoggedIn()) {
        redirect('/login.php');
    }
    $user = currentUser();
    if (!in_array($user['role'], $roles, true)) {
        redirectByRole();
    }
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $msg = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $msg;
}

function formatMoney(float $amount): string
{
    return 'Rs. ' . number_format($amount, 2);
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function imageUrl(string $filename, ?string $label = null): string
{
    $filename = basename($filename ?: '');
    $path = BASE_PATH . '/images/' . $filename;
    if ($filename && file_exists($path)) {
        return BASE_URL . '/images/' . rawurlencode($filename);
    }
    $text = urlencode($label ?: 'Food');
    return 'https://placehold.co/400x300/0F172A/FFFFFF?text=' . $text;
}

function uploadMenuImage(array $file): string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new InvalidArgumentException('Image upload failed. Please try again.');
    }
    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        throw new InvalidArgumentException('Image must be 2MB or smaller.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];
    if (!isset($allowed[$mime])) {
        throw new InvalidArgumentException('Only JPG, PNG, WebP, and GIF images are allowed.');
    }

    $dir = BASE_PATH . '/images';
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        throw new RuntimeException('Could not create images folder.');
    }

    $filename = 'menu_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
    $destination = $dir . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Could not save uploaded image.');
    }

    return $filename;
}

function deleteMenuImageFile(?string $filename): void
{
    $filename = basename($filename ?: '');
    if ($filename === '' || $filename === 'default-food.jpg') {
        return;
    }
    $path = BASE_PATH . '/images/' . $filename;
    if (is_file($path)) {
        unlink($path);
    }
}

function jsonResponse(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function getCart(): array
{
    return $_SESSION['cart'] ?? [];
}

function setCart(array $cart): void
{
    $_SESSION['cart'] = $cart;
}

function clearCart(): void
{
    unset($_SESSION['cart']);
}

function getOrderDraft(): array
{
    return $_SESSION['order_draft'] ?? [
        'customer_name' => '',
        'phone' => '',
        'table_id' => '',
    ];
}

function setOrderDraft(array $draft): void
{
    $_SESSION['order_draft'] = [
        'customer_name' => trim($draft['customer_name'] ?? ''),
        'phone' => trim($draft['phone'] ?? ''),
        'table_id' => (string) ($draft['table_id'] ?? ''),
    ];
}

function clearOrderDraft(): void
{
    unset($_SESSION['order_draft']);
}

function cartTotal(): float
{
    $total = 0;
    foreach (getCart() as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

function cartCount(): int
{
    $count = 0;
    foreach (getCart() as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

function orderRef(int $orderId): string
{
    return 'ORD-' . (1000 + $orderId);
}

function estimatedWaitMinutes(): int
{
    return Order::kitchenPrepLoadMinutes();
}

function orderStatusLabel(string $status): string
{
    return match ($status) {
        'pending' => 'Pending',
        'preparing' => 'Preparing',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
        default => ucfirst(str_replace('_', ' ', $status)),
    };
}

function customerOrderStatusLabel(string $status): string
{
    return match ($status) {
        'awaiting_cashier' => 'Awaiting Cashier',
        'reviewing' => 'Under Review',
        'confirmed' => 'Confirmed',
        'cancelled' => 'Cancelled',
        default => ucfirst(str_replace('_', ' ', $status)),
    };
}

function navActive(string $path): string
{
    $current = $_SERVER['SCRIPT_NAME'] ?? '';
    return str_contains($current, $path) ? 'active' : '';
}
