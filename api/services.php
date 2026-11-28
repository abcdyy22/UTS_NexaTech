<?php
require_once __DIR__ . '/config.php';
$method = $_SERVER['REQUEST_METHOD'];
$items = readServices();

if ($method === 'GET') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id > 0) {
        foreach ($items as $item) if ((int)$item['id'] === $id) respond(200, ['success'=>true, 'data'=>$item]);
        respond(404, ['success'=>false, 'message'=>'Data tidak ditemukan']);
    }
    respond(200, ['success'=>true, 'total'=>count($items), 'data'=>$items]);
}

if ($method === 'POST') {
    $body = requestBody();
    foreach (['name','summary','description'] as $field) {
        if (empty(trim($body[$field] ?? ''))) respond(422, ['success'=>false, 'message'=>"Field $field wajib diisi"]);
    }
    $ids = array_column($items, 'id');
    $newId = $ids ? max($ids) + 1 : 1;
    $newItem = [
        'id'=>$newId,
        'name'=>trim($body['name']),
        'icon'=>trim($body['icon'] ?? 'bi-stars'),
        'summary'=>trim($body['summary']),
        'description'=>trim($body['description']),
        'benefits'=>is_array($body['benefits'] ?? null) ? $body['benefits'] : []
    ];
    $items[] = $newItem;
    saveServices($items);
    respond(201, ['success'=>true, 'message'=>'Data berhasil ditambahkan', 'data'=>$newItem]);
}

if ($method === 'PUT') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id < 1) respond(400, ['success'=>false, 'message'=>'Parameter id wajib diisi']);
    $body = requestBody();
    foreach ($items as $index => $item) {
        if ((int)$item['id'] === $id) {
            $items[$index]['name'] = trim($body['name'] ?? $item['name']);
            $items[$index]['icon'] = trim($body['icon'] ?? $item['icon']);
            $items[$index]['summary'] = trim($body['summary'] ?? $item['summary']);
            $items[$index]['description'] = trim($body['description'] ?? $item['description']);
            $items[$index]['benefits'] = is_array($body['benefits'] ?? null) ? $body['benefits'] : $item['benefits'];
            saveServices($items);
            respond(200, ['success'=>true, 'message'=>'Data berhasil diperbarui', 'data'=>$items[$index]]);
        }
    }
    respond(404, ['success'=>false, 'message'=>'Data tidak ditemukan']);
}

if ($method === 'DELETE') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id < 1) respond(400, ['success'=>false, 'message'=>'Parameter id wajib diisi']);
    $filtered = array_values(array_filter($items, fn($item) => (int)$item['id'] !== $id));
    if (count($filtered) === count($items)) respond(404, ['success'=>false, 'message'=>'Data tidak ditemukan']);
    saveServices($filtered);
    respond(200, ['success'=>true, 'message'=>'Data berhasil dihapus']);
}
respond(405, ['success'=>false, 'message'=>'Method tidak diizinkan']);
