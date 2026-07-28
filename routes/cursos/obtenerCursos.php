<?php

header('Content-Type: application/json');

try {
    //code...
    require_once $_SERVER['DOCUMENT_ROOT'] . '/japenb/pruebas/api/controllers/CursoController.php';
    $cursosController = new CursoController();
    $lista_cursos = $cursosController->getAllCursos();

    echo json_encode ([
        'status'=> 'success',
        'data'=> $lista_cursos
    ]);

} catch (\Throwable $th) {
    //throw $th;
    http_response_code(500);

    echo json_encode ([
        'status'=> 'error',
        'message'=> $th->getMessage()
    ]);
}