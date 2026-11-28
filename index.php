<?php
require 'database.php';
require 'functions.php';
require 'router.php';
require 'Data_Validation.php';
require 'authin.php';
require 'config.php';



$router = [
    
    '/' => 'Views/index.view.php',
    '/register' => 'Controllers/register.php',
    '/login' => 'Controllers/login.php',
    '/404.php' => 'Views/StatusCodes/404.php',
    '/adminPage' => 'Controllers/admin/home.php',
    '/receptionistPage' => 'Controllers/receptionist/home.php',
    '/add_appoint' => 'Controllers/receptionist/home.php',
    '/adminPage' => 'Controllers/admin/home.php',
    '/AdminEmployeePage' => 'Controllers/admin/employees.php'
];

$ProjectName = "Scoppa HIT";
$name = "Home";
$DV = new DataValidation();

$test = $DV->password("");


if (!($test[0])) {
    echo "Error!";
    echo $test[1];
}
else{
    echo "password is valid";
}








// $DV = new DataValidation();

// $Obj_email = $DV->email("");































// $uri = $_SERVER['REQUEST_URI'];
// require router($uri,$router);





















