<?php
session_start();
$_SESSION['display_name'] ??= 'Гость';
require_once __DIR__ . '/../src/CatalogService.php';
$service = new CatalogService();
$notes = [];
$errorMessage = null;

try {
    // Читаем данные из датасета
    $notesPath = __DIR__ . '/../dataset/notes.json';
    $notes = $service->getNotes($notesPath);
} catch (Exception $e) {
    $errorMessage = "Ошибка при загрузке данных: " . $e->getMessage();
}
// Передаем переменную для шапки из сессии
$displayName = $_SESSION['display_name'];
require_once __DIR__ . '/../templates/list.php';