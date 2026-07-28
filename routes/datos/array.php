<?php
    header('Content-Type: application/json');
    
    require_once $_SERVER['DOCUMENT_ROOT']  . "/japenb/pruebas/api/controllers/datos/ArrayController.php";


    $array_ctrl = new ArrayIndexado();

    $array_ctrl->agregar(2);
    $array_ctrl->agregar(4);
    $array_ctrl->agregar(6);
    $array_ctrl->agregar(8);


    $buscar_dato = $array_ctrl->buscar(2);

    $buscar_indice = $array_ctrl->buscarPorIndice(2);

    $obtener_datos = $array_ctrl->obtenerDatos();

    $long = $array_ctrl-> longitud();

    $delete = $array_ctrl->eliminar(2);

    $data =[
        'buscar_dato' => $buscar_dato,
        'buscar_indice' => $buscar_indice,
        'long' => $long,
        'todo' => $obtener_datos,
        'del' => $delete,
        'newLong' => $array_ctrl->longitud()
    ];

    echo json_encode($data);