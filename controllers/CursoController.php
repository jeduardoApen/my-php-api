<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/japenb/pruebas/api/db/db.php';

class CursoController{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getAllCursos(){
        $query = 'SELECT * FROM curso';
        $result = $this->db->query($query);

        $cursos = [];
        while ($row = $result->fetch_assoc()) {
            $cursos[] = $row;
        }   
        return $cursos;
    }
    
}