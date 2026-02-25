<?php

class Database
{
    protected $pdo;


    public function __construct($config) {
       
        $dsn = "mysql:" .http_build_query($config, "", ";");
        
        $this->pdo = new PDO($dsn);

    }
    
    public function query($query, $params=[])
    {
        
        //prepare la requete
        $pdoStatement = $this->pdo-> prepare($query);
        //executer une requete 
        $pdoStatement->execute($params);
        //affecter le produit recupere dans la variable $produits
        return $pdoStatement;
    }
}