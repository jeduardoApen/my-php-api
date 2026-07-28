<?php

require_once $_SERVER['DOCUMENT_ROOT'] . "/japenb/pruebas/api/db/db.php";

class ProductoController
{
    private $db;
    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }
    public function obtenerProductos()
    {
        // Código aquí

        $query = "SELECT * FROM productos";

        $result = $this->db->query($query);

        $data = array();
        while ($file = $result->fetch_assoc()) {
            $data[] = $file;
        }

        var_dump($data);
    }

    public function crearProducto($request)
    {
        $nombre =  $request['nombre'];
        $descripcion = $request['descripcion'];
        $categoria = $request['categoria'];
        $precio  = (float) $request['precio'];
        $stock = (int) $request['stock'];

        $query = "INSERT
                    INTO
                    productos (nombre,
                    descripcion,
                    categoria,
                    precio,
                    stock)
                VALUES
                (
                '{$nombre}',
                '{$descripcion}',
                '{$categoria}',
                {$precio},
                {$stock}
                )";

        $result = $this->db->query($query);
        $last = $this->db->insert_id;


        $data = [
            'data' => $result,
            'last' => $last

        ];
        return ($data);
    }
}
