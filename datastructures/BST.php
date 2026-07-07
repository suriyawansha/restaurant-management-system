<?php

class BSTNode
{
    public function __construct(
        public array $data,
        public ?BSTNode $left = null,
        public ?BSTNode $right = null
    ) {}
}

/**
 * Binary Search Tree keyed by item_name for fast food search.
 */
class BST
{
    private ?BSTNode $root = null;

    public function insert(array $item): void
    {
        $this->root = $this->insertNode($this->root, $item);
    }

    private function insertNode(?BSTNode $node, array $item): BSTNode
    {
        if ($node === null) {
            return new BSTNode($item);
        }
        $key = strtolower($item['item_name'] ?? '');
        $nodeKey = strtolower($node->data['item_name'] ?? '');
        if ($key < $nodeKey) {
            $node->left = $this->insertNode($node->left, $item);
        } elseif ($key > $nodeKey) {
            $node->right = $this->insertNode($node->right, $item);
        }
        return $node;
    }

    public function search(string $name): ?array
    {
        $node = $this->searchNode($this->root, strtolower($name));
        return $node?->data;
    }

    private function searchNode(?BSTNode $node, string $key): ?BSTNode
    {
        if ($node === null) {
            return null;
        }
        $nodeKey = strtolower($node->data['item_name'] ?? '');
        if ($key === $nodeKey) {
            return $node;
        }
        if ($key < $nodeKey) {
            return $this->searchNode($node->left, $key);
        }
        return $this->searchNode($node->right, $key);
    }

    public function searchPartial(string $term): array
    {
        $results = [];
        $this->collectPartial($this->root, strtolower($term), $results);
        return $results;
    }

    private function collectPartial(?BSTNode $node, string $term, array &$results): void
    {
        if ($node === null) {
            return;
        }
        $this->collectPartial($node->left, $term, $results);
        $name = strtolower($node->data['item_name'] ?? '');
        if (str_contains($name, $term)) {
            $results[] = $node->data;
        }
        $this->collectPartial($node->right, $term, $results);
    }

    public function inOrder(): array
    {
        $result = [];
        $this->inOrderTraverse($this->root, $result);
        return $result;
    }

    private function inOrderTraverse(?BSTNode $node, array &$result): void
    {
        if ($node === null) {
            return;
        }
        $this->inOrderTraverse($node->left, $result);
        $result[] = $node->data;
        $this->inOrderTraverse($node->right, $result);
    }

    public function toVisualization(): array
    {
        return $this->nodeToArray($this->root);
    }

    private function nodeToArray(?BSTNode $node): ?array
    {
        if ($node === null) {
            return null;
        }
        return [
            'label' => $node->data['item_name'] ?? '?',
            'id' => $node->data['item_id'] ?? 0,
            'left' => $this->nodeToArray($node->left),
            'right' => $this->nodeToArray($node->right),
        ];
    }

    public static function fromMenuItems(array $items): self
    {
        $bst = new self();
        foreach ($items as $item) {
            $bst->insert($item);
        }
        return $bst;
    }
}
