<?php

class User
{
    public static function findByEmail(string $email): ?array
    {
        $stmt = getDB()->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public static function findById(int $id): ?array
    {
        $stmt = getDB()->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(string $name, string $email, string $password, string $role = 'staff'): int
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = getDB()->prepare('INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $email, $hash, $role]);
        return (int) getDB()->lastInsertId();
    }

    public static function authenticate(string $email, string $password): ?array
    {
        $user = self::findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            return $user;
        }
        return null;
    }

    public static function countByRole(): array
    {
        $stmt = getDB()->query('SELECT role, COUNT(*) as cnt FROM users GROUP BY role');
        return $stmt->fetchAll();
    }

    public static function allByRole(string $role): array
    {
        $stmt = getDB()->prepare('SELECT id, full_name, email, role, created_at FROM users WHERE role = ? ORDER BY full_name');
        $stmt->execute([$role]);
        return $stmt->fetchAll();
    }

    public static function update(int $id, array $data): bool
    {
        if (!empty($data['password'])) {
            $stmt = getDB()->prepare('UPDATE users SET full_name = ?, email = ?, password = ?, role = ? WHERE id = ?');
            return $stmt->execute([
                $data['full_name'],
                $data['email'],
                password_hash($data['password'], PASSWORD_DEFAULT),
                $data['role'],
                $id,
            ]);
        }
        $stmt = getDB()->prepare('UPDATE users SET full_name = ?, email = ?, role = ? WHERE id = ?');
        return $stmt->execute([$data['full_name'], $data['email'], $data['role'], $id]);
    }

    public static function delete(int $id): bool
    {
        $stmt = getDB()->prepare('DELETE FROM users WHERE id = ? AND role != ?');
        return $stmt->execute([$id, 'admin']);
    }

    public static function allCustomers(): array
    {
        $sql = 'SELECT u.id, u.full_name, u.email, c.customer_id, c.phone,
                CASE WHEN v.vip_id IS NOT NULL THEN 1 ELSE 0 END as is_vip
                FROM users u
                LEFT JOIN customers c ON c.user_id = u.id
                LEFT JOIN vip_customers v ON v.customer_id = c.customer_id
                WHERE u.role = "customer"
                ORDER BY u.full_name';
        return getDB()->query($sql)->fetchAll();
    }
}
