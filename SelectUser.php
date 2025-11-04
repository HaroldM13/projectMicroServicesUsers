<?php
require_once "vendor/econea/nusoap/src/nusoap.php";
require_once "config/database.php";
require_once "models/UserModel.php";

$namespace = "SelectUserSOAP";
$server = new soap_server();
$server->configureWSDL("SelectUser", $namespace);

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

// Definir tipo complejo de usuario
$server->wsdl->addComplexType(
    'User',
    'complexType',
    'struct',
    'all',
    '',
    array(
        'id' => array('name' => 'id', 'type' => 'xsd:int'),
        'user_name' => array('name' => 'user_name', 'type' => 'xsd:string'),
        'lastname' => array('name' => 'lastname', 'type' => 'xsd:string'),
        'doc_type_id' => array('name' => 'doc_type_id', 'type' => 'xsd:int'),
        'usu_correo' => array('name' => 'usu_correo', 'type' => 'xsd:string'),
        'num_doc' => array('name' => 'num_doc', 'type' => 'xsd:string'),
        'address' => array('name' => 'address', 'type' => 'xsd:string'),
        'phone' => array('name' => 'phone', 'type' => 'xsd:string')
    )
);

// Definir tipo array de usuarios
$server->wsdl->addComplexType(
    'UserArray',
    'complexType',
    'array',
    '',
    'SOAP-ENC:Array',
    array(),
    array(array('ref'=>'SOAP-ENC:arrayType','wsdl:arrayType'=>'tns:User[]')),
    'tns:User'
);

// Registrar servicio
$server->register(
    'SelectUserService',
    array('data' => 'tns:UserId'),
    array('return' => 'tns:UserArray'),
    $namespace,
    false,
    'rpc',
    'encoded',
    'Listar usuario'
);

$POST_DATA = file_get_contents("php://input");
$server->service($POST_DATA);
exit();
