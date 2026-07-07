<?php

class Menu
{
    public static function all(): array
    {
        $stmt = getDB()->query('SELECT * FROM menu_items WHERE is_available = 1 ORDER BY category, item_name');
        return $stmt->fetchAll();
    }

    public static function allIncludingUnavailable(): array
    {
        return getDB()->query('SELECT * FROM menu_items ORDER BY category, item_name')->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $stmt = getDB()->prepare('SELECT * FROM menu_items WHERE item_id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function getLinkedList(): LinkedList
    {
        return LinkedList::fromArray(self::allIncludingUnavailable());
    }

    public static function getBST(): BST
    {
        return BST::fromMenuItems(self::all());
    }

    public static function search(string $term): array
    {
        $bst = self::getBST();
        if (trim($term) === '') {
            return self::all();
        }
        $exact = $bst->search($term);
        if ($exact) {
            return [$exact];
        }
        return $bst->searchPartial($term);
    }

    public static function add(array $data): int
    {
        $stmt = getDB()->prepare('INSERT INTO menu_items (item_name, description, category, price, image) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([
            $data['item_name'],
            $data['description'] ?? '',
            $data['category'],
            $data['price'],
            $data['image'] ?? 'default-food.jpg',
        ]);
        $id = (int) getDB()->lastInsertId();
        getDB()->prepare('INSERT INTO popular_foods (item_id, total_orders) VALUES (?, 0)')->execute([$id]);
        return $id;
    }

    public static function update(int $id, array $data): bool
    {
        $list = self::getLinkedList();
        $list->updateById($id, $data);
        $stmt = getDB()->prepare('UPDATE menu_items SET item_name=?, description=?, category=?, price=?, image=?, is_available=? WHERE item_id=?');
        return $stmt->execute([
            $data['item_name'],
            $data['description'] ?? '',
            $data['category'],
            $data['price'],
            $data['image'] ?? 'default-food.jpg',
            $data['is_available'] ?? 1,
            $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $list = self::getLinkedList();
        $list->removeById($id);
        $stmt = getDB()->prepare('DELETE FROM menu_items WHERE item_id = ?');
        return $stmt->execute([$id]);
    }

    public static function count(): int
    {
        return (int) getDB()->query('SELECT COUNT(*) FROM menu_items')->fetchColumn();
    }

    public static function categories(): array
    {
        $stmt = getDB()->query('SELECT DISTINCT category FROM menu_items ORDER BY category');
        return array_column($stmt->fetchAll(), 'category');
    }
}
