<?php
// Функция для загрузки сотрудников из CSV
function loadEmployees(string $filepath): array {
    $employees = [];
    if (($handle = fopen($filepath, 'r')) !== FALSE) {
        // Читаем первую строку (заголовки)
        $headers = fgetcsv($handle, 1000, ',');

        // Читаем остальные строки
        while (($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
            // Соединяем заголовки с данными в удобный ассоциативный массив
            if (count($headers) === count($data)) {
                $employees[] = array_combine($headers, $data);
            }
        }
        fclose($handle);
    }
    return $employees;
}
