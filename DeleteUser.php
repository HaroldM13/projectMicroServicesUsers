<?php
require_once "vendor/econea/nusoap/src/nusoap.php";
require_once "config/database.php";

$namespace = "DeleteUserSOAP";
$server = new soap_server();
$server->configureWSDL("DeleteUser", $namespace);

// Definir tipo complejo de usuario
$server->wsdl->addComplexType(
    'UserId',
    'complexType',
    'struct',
    'all',
    '',
    array(
        'user_id' => array('name' => 'user_id', 'type' => 'xsd:int')
    )
);

// Registrar servicio
$server->register(
    'DeleteUserService',
    array('data' => 'tns:UserId'),
    array('return' => 'xsd:string'),
    $namespace,
    false,
    'rpc',
    'encoded',
    'Eliminar Usuario'
);


$POST_DATA = file_get_contents("php://input");
$server->service($POST_DATA);
exit();
