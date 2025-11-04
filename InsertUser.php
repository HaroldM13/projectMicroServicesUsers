<?php
require_once "vendor/econea/nusoap/src/nusoap.php";
require_once "config/database.php";
//require_once "models/UserModel.php";

$namespace = "InsertUserSOAP";
$server = new soap_server();
$server->configureWSDL('InsertUser', $namespace);

// Definir tipo complejo
$server->wsdl->addComplexType(
    'InsertUser',
    'complexType',
    'struct',
    'all',
    '',
    array(
        'user_name' => array('name' => 'user_name', 'type' => 'xsd:string'),
        'lastname'  => array('name' => 'lastname', 'type' => 'xsd:string'),
        'doc_type_id' => array('name' => 'doc_type_id', 'type' => 'xsd:int'),
        'usu_correo' => array('name' => 'usu_correo', 'type' => 'xsd:string'),
        'num_doc'   => array('name' => 'num_doc', 'type' => 'xsd:string'),
        'address'   => array('name' => 'address', 'type' => 'xsd:string'),
        'phone'     => array('name' => 'phone', 'type' => 'xsd:string')
    )
);

// Registrar servicio
$server->register(
    'InsertUserService',
    array('data' => 'tns:InsertUser'),
    array('return' => 'xsd:string'),
    $namespace,
    false,
    'rpc',
    'encoded',
    'Inserta un nuevo usuario'
);

$POST_DATA = file_get_contents("php://input");
$server->service($POST_DATA);
exit();
