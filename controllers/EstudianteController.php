<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/japenb/pruebas/api/db/db.php';

class EstudianteController
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getAllEstudiantes()
    {
        $query = "SELECT * FROM student";
        $result = $this->db->query($query);

        $estudiantes = [];
        while ($row = $result->fetch_assoc()) {
            $estudiantes[] = $row;
        }

        return $estudiantes;
    }

    public function registrarEstudiante($data)
    {

        try {
            if (!isset($data['nombre']) || !isset($data['email']) || !isset($data['telefono'])) {
                throw new Exception("Missing required fields: nombre, email, telefono");
            }

            $nombre = $this->db->real_escape_string($data['nombre']);
            $email = $this->db->real_escape_string($data['email']);
            $phone = $this->db->real_escape_string($data['telefono']);

            $query = "INSERT INTO student (nombre, email, phone) VALUES ('$nombre', '$email', '$phone')";

            if ($this->db->query($query) === TRUE) {
                return [
                    'status' => 'success',
                    'message' => 'Student registered successfully',
                    'data' => [
                        'id' => $this->db->insert_id,
                        'nombre' => $nombre,
                        'email' => $email,
                        'phone' => $phone
                    ]
                ];
            }
        } catch (\Throwable $th) {
            throw new Exception("Error inserting record: " . $this->db->error);
        }
    }
}
