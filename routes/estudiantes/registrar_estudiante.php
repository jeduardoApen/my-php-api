<?php

header('Content-Type: application/json');

try {
    //code...
    require_once $_SERVER['DOCUMENT_ROOT'] . '/japenb/pruebas/api/controllers/EstudianteController.php';

    $input = json_decode(file_get_contents('php://input'), true);

    if($input === null){
        throw new Exception("Invalid JSON input");
        
    }


    $estudianteController = new EstudianteController();
    $result =  $estudianteController->registrarEstudiante($input);

    echo json_encode($result);

} catch (\Throwable $th) {
    //throw $th;

    http_response_code(500);
    echo json_encode ([
        'status'=> 'error',
        'message'=> $th->getMessage()
    ]);
}