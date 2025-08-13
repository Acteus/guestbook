<?php

class Database
{
    public $connection;
    public function __construct($config, $username = 'root', $password = '')
    {

        $dsn = "mysql:" . http_build_query($config, '', ';');


        $this->connection = new PDO($dsn, $username, $password, [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    public function query($query, $params = [])
    {
        // connect to the database
        // dsn - string that declares your connection to the database (what port, what host, what database name)
        //127.0.0.1 3306
        
        $statement = $this->connection->prepare($query);
        $statement->execute($params);

        return $statement;
    }
}