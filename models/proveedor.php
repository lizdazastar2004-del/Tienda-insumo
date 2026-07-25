<?php
require_once __DIR__ . '/../config/database.php';

class Proveedor
{
    private $conn;

    public function __construct()
    {
        global $conn;
        $this->conn = $conn;
    }

    public function registrar($Nit, $razon_social, $direccion, $telefono, $email, $estado = 'Activo')
    {

        $query = 'INSERT INTO proveedores (nit, razon_social, direccion, telefono, email, estado) VALUES (?, ?, ?, ?, ?, ?)';

        $stmt = $this->conn->prepare($query);
        if ($stmt) {
            $stmt->bind_param('ssssss', $Nit, $razon_social, $direccion, $telefono, $email, $estado);
            $result = $stmt->execute();
            $stmt->close();
            return $result;
        }
        return false;
    }

    public function emailExiste($email)
    {
        $query = 'SELECT id_proveedor FROM proveedores WHERE email = ?';
        $stmt = $this->conn->prepare($query);
        if ($stmt) {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $stmt->store_result();
            $num_rows = $stmt->num_rows;
            $stmt->close();
            return $num_rows > 0;
        }
        return false;
    }
    public function nitExiste($nit)
    {
        $query = 'SELECT id_proveedor FROM proveedores WHERE nit = ?';
        $stmt = $this->conn->prepare($query);
        if ($stmt) {
            $stmt->bind_param('s', $nit);
            $stmt->execute();
            $stmt->store_result();
            $num_rows = $stmt->num_rows;
            $stmt->close();
            return $num_rows > 0;
        }
        return false;
    }

    public function obtenerPorid($id_proveedor)
    {
        $query = 'SELECT id_proveedor, nit, razon_social, direccion, telefono, email, estado FROM proveedores WHERE id_proveedor = ?';
        $stmt = $this->conn->prepare($query);
        if ($stmt) {
            $stmt->bind_param('s', $id_proveedor);
            $stmt->execute();
            $result = $stmt->get_result();
            $proveedor = $result->fetch_assoc();
            $stmt->close();
            return $proveedor;
        }
        return null;
    }

    public function obtenerTodos()
    {
        $query = 'SELECT u.id_proveedor, u.nit, u.razon_social, u.direccion, u.telefono, u.email, u.estado 
                  FROM proveedores u';
        $result = $this->conn->query($query);
        $proveedores = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $proveedores[] = $row;
            }
        }
        return $proveedores;
    }

    public function obtenerEstados()
    {
        return [
            'Activo' => 'Activo',
            'Inactivo' => 'Inactivo'
        ];
    }
}
?>