<?php
class GestorPDO extends Connection{
    public function __construct(){
        parent::__construct();
    }
    
    public function listar() {
    $query = 'SELECT * FROM bici';
    $stmt=$this->conn->query($query);
    $listado = [];
    while ($value = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $bici = new Bici($value['nombre'], $value['precio'], $value['electrica'], $value['id']);
        $listado[] = $bici;
    }
    return $listado;
}

    public function agregar(Bici $bici) {
        $nombre = $bici->getNombre();
        $precio = $bici->getPrecio();
        $electrica = $bici->getElectrica();
        $sql = "INSERT INTO bici (nombre, precio, electrica) VALUES ('$nombre', $precio, $electrica)";
        return $this->conn->exec($sql);
    }
    public function eliminar($id) {
    $sql = 'DELETE FROM bici WHERE id = :id';
    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(':id', $id);
    return $stmt->execute();
}
    public function actualizar($producto){
        $sql = "UPDATE bici SET nombre=:nombre, precio=:precio, electrica=:electrica WHERE id=:id";
        $stmt=$this->conn->prepare($sql);
        $stmt->bindValue(':nombre', $producto->getNombre());
        $stmt->bindValue(':precio', $producto->getPrecio());
        $stmt->bindValue(':electrica', $producto->getElectrica());
        $stmt->bindValue(':id', $producto->getId());
        return $stmt->execute();
    } 

    public function buscar($id) {
    $sql = "SELECT * FROM bici WHERE id = :id";
    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(':id', $id);
    $stmt->execute();

    $value = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($value) {
        return new Bici($value['nombre'], $value['precio'], $value['electrica'], $value['id']);
    }

    return null;
}

    public function registrarUsuario(Usuario $user){
        try {
            $sql = "INSERT INTO Usuario (email, password) VALUES (:email, :password)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':email', $user->getEmail());
            $stmt->bindValue(':password', $user->getPassword());

            return $stmt->execute();
        } catch (PDOException $e){
            echo $e->getMessage() . $e->getCode();
        }
    }

    public function buscarUsuarioPorEmail($email){
        $sql = 'SELECT * FROM Usuario WHERE email = :email LIMIT 1';
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        $value = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($value){
            return new Usuario($value['email'], $value['PASSWORD'], $value['id']);
        }

        return false;
    }
}