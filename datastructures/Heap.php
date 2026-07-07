<?php

/**
 * Max-Heap for popular food ranking (by total_orders).
 */
class Heap
{
    private array $heap = [];

    public function insert(array $item): void
    {
        $this->heap[] = $item;
        $this->heapifyUp(count($this->heap) - 1);
    }

    public function extractMax(): ?array
    {
        if (empty($this->heap)) {
            return null;
        }
        $max = $this->heap[0];
        $last = array_pop($this->heap);
        if (!empty($this->heap)) {
            $this->heap[0] = $last;
            $this->heapifyDown(0);
        }
        return $max;
    }

    public function peek(): ?array
    {
        return $this->heap[0] ?? null;
    }

    public function updateCount(int $itemId, int $count): void
    {
        foreach ($this->heap as $i => $item) {
            if (($item['item_id'] ?? 0) == $itemId) {
                $this->heap[$i]['total_orders'] = $count;
                $this->heapifyUp($i);
                $this->heapifyDown($i);
                return;
            }
        }
        $this->insert(['item_id' => $itemId, 'total_orders' => $count]);
    }

    public function getTop(int $n = 5): array
    {
        $copy = new self();
        foreach ($this->heap as $item) {
            $copy->insert($item);
        }
        $top = [];
        for ($i = 0; $i < $n && !$copy->isEmpty(); $i++) {
            $top[] = $copy->extractMax();
        }
        return $top;
    }

    public function size(): int
    {
        return count($this->heap);
    }

    public function isEmpty(): bool
    {
        return empty($this->heap);
    }

    public function toArray(): array
    {
        return $this->heap;
    }

    private function heapifyUp(int $i): void
    {
        while ($i > 0) {
            $parent = (int) floor(($i - 1) / 2);
            if ($this->compare($i, $parent) <= 0) {
                break;
            }
            $this->swap($i, $parent);
            $i = $parent;
        }
    }

    private function heapifyDown(int $i): void
    {
        $n = count($this->heap);
        while (true) {
            $largest = $i;
            $left = 2 * $i + 1;
            $right = 2 * $i + 2;
            if ($left < $n && $this->compare($left, $largest) > 0) {
                $largest = $left;
            }
            if ($right < $n && $this->compare($right, $largest) > 0) {
                $largest = $right;
            }
            if ($largest === $i) {
                break;
            }
            $this->swap($i, $largest);
            $i = $largest;
        }
    }

    private function compare(int $a, int $b): int
    {
        $countA = $this->heap[$a]['total_orders'] ?? 0;
        $countB = $this->heap[$b]['total_orders'] ?? 0;
        return $countA <=> $countB;
    }

    private function swap(int $a, int $b): void
    {
        [$this->heap[$a], $this->heap[$b]] = [$this->heap[$b], $this->heap[$a]];
    }

    public static function fromPopularFoods(array $items): self
    {
        $heap = new self();
        foreach ($items as $item) {
            $heap->insert($item);
        }
        return $heap;
    }
}
