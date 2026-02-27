<?php
class Connection {
    protected $conn;
    private $configFile = "conf.json";

    public function __construct(){
        $this->makeConnection();
    }

    public function makeConnection(){
        $configData = file_get_contents($this->configFile); /* Transf fichero a string */
        $c = json_decode($configData, true); /* me convierte configData en array */

        $dsn = "mysql:host=" . $c['host'] . ";dbname=" . $c['db'];

        $this->conn = new PDO($dsn, $c['userName'], $c['password']);
    }

    public function getConn(){
        return $this->conn;
    }

    public function __destruct(){
        $this->conn = null;
    }
}