<?php
    // Require composer autoloader
require __DIR__ . '/vendor/autoload.php';
 // Require RedBeanPHP
 require 'rb.php';

 // conexión a la base de datos
     R::setup( 'mysql:host=localhost;dbname=tienda', 'root', '' );

// Create Router instance
$router = new \Bramus\Router\Router();

//Le damos permisos para acceder a varias opciones
$router->options('.*' , function(){
    //Allows CORS preflight requests
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
    exit();
});

// This route handling function will only be executed when visiting http(s)://www.example.org/about
$router->get('/', function() {
    //echo 'Hola soy tu API, soy el router';
    //Consultamos a la base de satos

    $categoria = R::find('categoria');
    //Creamos las cabeceras
    header('Access-Control-Allow-Origin: *');
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(R::exportAll($categoria));
});


  

// Define routes
// ...

// Run it!
$router->run();
?>