<?php
class GestorPDO extends Connection{
    public function __construct(){
        parent::__construct();
    }
    
    public function listar() {
        $query = 'SELECT * FROM bici';
        $stmt = $this->conn->query($query);
        $listado = [];
        while ($value = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $bici = new Bici($value['id'], $value['nombre'], $value['precio'], $value['electrica']);
            $listado[]=$bici;
        };
        return $listado;
    }
}