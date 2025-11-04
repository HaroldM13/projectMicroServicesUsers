<?php
require_once "vendor/econea/nusoap/src/nusoap.php"; // Asegúrate de que el camino a nusoap.php sea correcto

// Definimos el servidor SOAP
$server = new soap_server();
$server->configureWSDL('product_service', 'urn:product_service');

$server->wsdl->addComplexType(
    'Product',
    'complexType',
    'struct',
    'all',
    '',
    array(
        'id' => array('name' => 'id', 'type' => 'xsd:int'),
        'nombre' => array('name' => 'nombre', 'type' => 'xsd:string'),
        'categoria_id' => array('name' => 'categoria_id', 'type' => 'xsd:int'),
        'stock' => array('name' => 'stock', 'type' => 'xsd:int'),
        'precio' => array('name' => 'precio', 'type' => 'xsd:string'),
        'estado' => array('name' => 'estado', 'type' => 'xsd:string'),
        'created_at' => array('name' => 'created_at', 'type' => 'xsd:string'),
        'updated_at' => array('name' => 'updated_at', 'type' => 'xsd:string'),
        'categoria' => array('name' => 'categoria', 'type' => 'xsd:string')
    )
);

// Definir tipo array de usuarios
$server->wsdl->addComplexType(
    'ProductsArray',
    'complexType',
    'array',
    '',
    'SOAP-ENC:Array',
    array(),
    array(array('ref'=>'SOAP-ENC:arrayType','wsdl:arrayType'=>'tns:Product[]')),
    'tns:Product'
);

// Definir tipo complejo de usuario
$server->wsdl->addComplexType(
    'ProductsResponse',
    'complexType',
    'struct',
    'all',
    '',
    array(
        'sucess' => array('name' => 'sucess', 'type' => 'xsd:boolean'),
        'message' => array('name' => 'message', 'type' => 'xsd:string'),
        'data' => array('name' => 'data', 'type' => 'tns:ProductsArray')
    )
);


// Definimos el método para traer datos de una API REST externa
$server->register('getAllProducts', 
    array(),
    array('return' => 'tns:ProductsResponse'),
    'urn:product_service',
    false,
    'rpc',
    'encoded',
    'Obtiene todos los productos desde una API REST externa'
);



function getAllProducts() {
    $url = 'http://127.0.0.1:8000/api/productos'; // Cambia esto a la URL de tu API

    // Inicializamos cURL
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);

    // Ejecutamos la solicitud
    $response = curl_exec($ch);

    // Manejo de errores de cURL
    if (curl_errno($ch)) {
        curl_close($ch);
        return array(
            'sucess' => false,
            'message' => 'Error en cURL: ' . curl_error($ch),
            'data' => array()
        );
    }
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    // Decodificamos la respuesta
    $responseData = json_decode($response, true);
    if ($httpCode == 200 && isset($responseData['sucess']) && $responseData['sucess'] === true) {
        $productos = array();
        if (isset($responseData['data']) && is_array($responseData['data'])) {
            foreach ($responseData['data'] as $producto) {
                $productos[] = array(
                    'id' => (int)$producto['id'],
                    'nombre' => (string)($producto['nombre'] ?? ''),
                    'categoria_id' => (int)($producto['categoria_id'] ?? 0),
                    'stock' => (int)($producto['stock'] ?? 0),
                    'precio' =>(string)($producto['precio'] ?? '0.0'),
                    'estado' => (string)($producto['estado'] ?? 'A'),
                    'created_at' => (string)$producto['created_at'] ?? '',
                    'updated_at' => (string)$producto['updated_at'] ?? '',
                    'categoria' => (string)($producto['categoria']['nombre'] ?? '')
                );
            }
        }

        return array(
            'sucess' => true,
            'message' => $responseData['message'] ?? 'Productos obtenidos exitosamente',
            'data' => $productos
        );
        
    } else {
        return array(
            'sucess' => false,
            'message' => $responseData['message'] ?? 'Error al obtener productos',
            'data' => array()
        );
    }
}

// Procesamos la solicitud SOAP
$server->service(file_get_contents("php://input"));
?>