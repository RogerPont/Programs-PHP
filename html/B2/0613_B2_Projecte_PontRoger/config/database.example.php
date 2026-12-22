<?php

/**
 * Database es on es crea totes les taules de la base de dades.
 */
return [
    'host' => 'localhost',
    'username' => 'root',
    'password' => '',
    'port' => '3306',
    'database' => 'blog_mvc',
    'charset' => 'utf8mb4',
    'options' => 
    [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, 
                    PDO::ATTR_EMULATE_PREPARES   => false,
    ],
];

?>