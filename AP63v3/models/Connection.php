<?php
class Connection {
    protected $conn;
    private $configFile = __DIR__ . "/../conf.json";

    public function __construct(){
        $this->makeConnection();
    }

    public function makeConnection(){
        try {
            if(!file_exists($this->configFile)){
                throw new Exception("Error: fichero no existente");
            }
            $configData = file_get_contents($this->configFile); /* Transf fichero a string */
            $c = json_decode($configData, true); /* me convierte configData en array */

            $dsn = "mysql:host=" . $c['host'] . ";dbname=" . $c['db'];

            $this->conn = new PDO($dsn, $c['userName'], $c['password']);
        } catch (PDOException $e) {
            echo "<br> Mensaje: " . $e->getMessage() . "<br>";
            echo "<br> Código de error mySQL: " . $e->getCode() . "<br>";
        } catch (Exception $e) {
            echo "Error de sistema: " . $e->getMessage();
        }
    }

    public function getConn(){
        return $this->conn;
    }

    public function __destruct(){
        $this->conn = null;
    }
}