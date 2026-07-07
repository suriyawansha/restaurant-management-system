<?php

/**
 * FIFO Queue for order management.
 * VIP orders are served before regular orders (priority sub-queues).
 */
class Queue
{

private array $vipItems = [];
    private array $regularItems = [];

    public function enqueue(mixed $item, bool $isVip = false): void
    {
        if ($isVip) {
            $this->vipItems[] = $item;
        } else {
            $this->regularItems[] = $item;
        }
    }

    public function dequeue(): mixed
    {
        if (!empty($this->vipItems)) {
            return array_shift($this->vipItems);
        }
        if (!empty($this->regularItems)) {
            return array_shift($this->regularItems);
        }
        return null;
    }

    public function peek(): mixed
    {
        if (!empty($this->vipItems)) {
            return $this->vipItems[0];
        }
        if (!empty($this->regularItems)) {
            return $this->regularItems[0];
        }
        return null;
    }

    public function length(): int
    {
        return count($this->vipItems) + count($this->regularItems);
    }

    public function isEmpty(): bool
    {
        return $this->length() === 0;
    }

    public function toArray(): array
    {
        return [
            'vip' => $this->vipItems,
            'regular' => $this->regularItems,
            'all' => array_merge($this->vipItems, $this->regularItems),
        ];
    }

    public function getPosition(mixed $orderId): int
    {
        $all = array_merge($this->vipItems, $this->regularItems);
        foreach ($all as $i => $order) {
            $id = is_array($order) ? ($order['order_id'] ?? null) : $order;
            if ((int) $id === (int) $orderId) {
                return $i + 1;
            }
        }
        return 0;
    }

    public static function fromPendingOrders(array $orders): self
    {
        $q = new self();
        foreach ($orders as $order) {
            $q->enqueue($order, (bool) ($order['is_vip'] ?? false));
        }
        return $q;
    }
}
