<?php

class ListNode
{
    public function __construct(
        public mixed $data,
        public ?ListNode $next = null
    ) {}
}

/**
 * Singly Linked List for dynamic menu management.
 */
class LinkedList
{
    private ?ListNode $head = null;
    private int $size = 0;

    public function add(mixed $data): void
    {
        $node = new ListNode($data);
        if ($this->head === null) {
            $this->head = $node;
        } else {
            $current = $this->head;
            while ($current->next !== null) {
                $current = $current->next;
            }
            $current->next = $node;
        }
        $this->size++;
    }

    public function removeById(int $itemId): bool
    {
        if ($this->head === null) {
            return false;
        }
        if (($this->head->data['item_id'] ?? null) == $itemId) {
            $this->head = $this->head->next;
            $this->size--;
            return true;
        }
        $current = $this->head;
        while ($current->next !== null) {
            if (($current->next->data['item_id'] ?? null) == $itemId) {
                $current->next = $current->next->next;
                $this->size--;
                return true;
            }
            $current = $current->next;
        }
        return false;
    }

    public function updateById(int $itemId, array $newData): bool
    {
        $node = $this->findNode($itemId);
        if ($node) {
            $node->data = array_merge($node->data, $newData);
            return true;
        }
        return false;
    }

    public function findNode(int $itemId): ?ListNode
    {
        $current = $this->head;
        while ($current !== null) {
            if (($current->data['item_id'] ?? null) == $itemId) {
                return $current;
            }
            $current = $current->next;
        }
        return null;
    }

    public function traverse(): array
    {
        $result = [];
        $current = $this->head;
        while ($current !== null) {
            $result[] = $current->data;
            $current = $current->next;
        }
        return $result;
    }

    public function size(): int
    {
        return $this->size;
    }

    public function toVisualization(): array
    {
        $nodes = [];
        $current = $this->head;
        $i = 0;
        while ($current !== null) {
            $nodes[] = [
                'index' => $i,
                'label' => $current->data['item_name'] ?? 'Node',
                'id' => $current->data['item_id'] ?? $i,
            ];
            $current = $current->next;
            $i++;
        }
        return $nodes;
    }

    public static function fromArray(array $items): self
    {
        $list = new self();
        foreach ($items as $item) {
            $list->add($item);
        }
        return $list;
    }
}
