<?php

header('Content-Type: application/json');

try {
    //code...
    require_once $_SERVER['DOCUMENT_ROOT'] . '/japenb/pruebas/api/controllers/EstudianteController.php';
    $estudianteController = new EstudianteController();
    $estudiantes = $estudianteController->getAllEstudiantes();  
    echo json_encode([
        'status' => 'success',
        'data' => $estudiantes
    ]);

} catch (\Throwable $th) {
    //throw $th;
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $th->getMessage()
    ]);
}




