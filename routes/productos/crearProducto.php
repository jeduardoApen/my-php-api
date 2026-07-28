<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    http_response_code(405); 
    echo json_encode(['error' => 'Método no permitido. Se requiere POST']);
    exit;
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/japenb/pruebas/api/controllers/ProductoController.php';
$input_string = file_get_contents('php://input');
$input = json_decode($input_string, true);

$product = new ProductoController();
$result = $product->crearProducto($input);

$data = [
    'out' => $result,
    'in' => $input
];

echo json_encode($data);
