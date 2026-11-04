<?php
class Category {
    public function __construct(
        private int $category_id,
        private string $name,
) {}
    public function getCategoryId(): int {
        return $this->category_id;
    }
    public function getName(): string {
        return $this->name;
    }
}