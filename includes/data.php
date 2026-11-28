<?php
function getServices(): array {
    $file = __DIR__ . '/../data/services.json';
    $data = json_decode(file_get_contents($file), true);
    return is_array($data) ? $data : [];
}
function getServiceById(int $id): ?array {
    foreach (getServices() as $service) if ((int)$service['id'] === $id) return $service;
    return null;
}
