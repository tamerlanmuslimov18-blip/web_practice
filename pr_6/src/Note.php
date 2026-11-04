<?php

class Note {
    public function __construct(
        private int $id,
        private string $title,
        private bool $done
    ) {}

    public function getId(): int {
        return $this->id;
    }

    public function getTitle(): string {
        return $this->title;
    }

    public function getDone(): bool {
        return $this->done;
    }
}