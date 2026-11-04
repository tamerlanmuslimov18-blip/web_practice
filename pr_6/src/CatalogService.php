<?php
require_once __DIR__ . '/Note.php';
class CatalogService {
    public function getNotes(string $jsonPath): array {
        $notes = [];
        if (!file_exists($jsonPath)) {
            throw new Exception("Файл с данными не найден");
        }

        $jsonData = file_get_contents($jsonPath);
    
        $data = json_decode($jsonData, true, 512, JSON_THROW_ON_ERROR);

        foreach ($data as $item) {
            $notes[] = new Note(
                $item['id'] ?? 0,
                $item['title'] ?? 'Без заголовка',
                $item['done'] ?? 'false'
            );
        }

        return $notes;
    }
}