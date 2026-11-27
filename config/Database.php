<?php

namespace RestauranteLegal\Config;

use PDO;

class Database
{


    private string $host = 'localhost';
    private string $database = 'restaurantelegal_bd';
    private string $user = 'root';
    private string $pwd = 'usbw';
    private string $port = '3311';
    private ?PDO $conexao;

    public function conectar()
    {

        $this->conexao = null;

        $dsn = 'mysql:host=' . $this->host . ';port=' . $this->port . ';dbname=' . $this->database . ';charset=utf8';
        try {
            $this->conexao = new PDO($dsn, $this->user, $this->pwd);
            $this->conexao->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );
        } catch (\PDOException $e) {
            throw new \PDOException(
                "Não foi possível conectar ao banco de dados: " . $e->getMessage()
            );
        }
        try {
            $this->conexao = new PDO($dsn, $this->user, $this->pwd);

            $this->conexao->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch (\PDOException $e) {
            throw new \PDOException(
                "Não foi possível conectar ao banco de dados: " . $e->getMessage()
            );
        }

        return $this->conexao;
    }


}