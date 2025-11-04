<?php
require_once "vendor/econea/nusoap/src/nusoap.php";
require_once "config/database.php";

$namespace = "UpdateUserSOAP";
$server = new soap_server();
$server->configureWSDL("UpdateUser", $namespace);


// Definir tipo complejo de usuario
$server->wsdl->addComplexType(
    'User',
    'complexType',
    'struct',
    'all',
    '',
    array(
        'user_id' => array('name' => 'user_id', 'type' => 'xsd:int'),
        'user_name' => array('name' => 'user_name', 'type' => 'xsd:string'),
        'lastname' => array('name' => 'lastname', 'type' => 'xsd:string'),
        'doc_type_id' => array('name' => 'doc_type_id', 'type' => 'xsd:int'),
        'usu_correo' => array('name' => 'usu_correo', 'type' => 'xsd:string'),
        'num_doc' => array('name' => 'num_doc', 'type' => 'xsd:string'),
        'address' => array('name' => 'address', 'type' => 'xsd:string'),
        'phone' => array('name' => 'phone', 'type' => 'xsd:string')
    )
);

// Registrar servicio
$server->register(
    'UpdateUserService',
    array('data' => 'tns:User'),
    array('return' => 'xsd:string' || 'tns:User'),
    $namespace,
    false,
    'rpc',
    'encoded',
    'Actualizar Usuario'
);

$POST_DATA = file_get_contents("php://input");
$server->service($POST_DATA);
exit();
