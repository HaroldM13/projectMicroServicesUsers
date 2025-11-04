<?php
require_once "vendor/econea/nusoap/src/nusoap.php"; // Asegúrate de que el camino a nusoap.php sea correcto

// Definimos el servidor SOAP
$server = new soap_server();
$server->configureWSDL('product_service', 'urn:product_service');

$server->wsdl->addComplexType(
    'InsertProduct',
    'complexType',
    'struct',
    'all',
    '',
    array(
        'nombre' => array('name' => 'nombre', 'type' => 'xsd:string'),
        'categoria_id'  => array('name' => 'categoria_id', 'type' => 'xsd:int'),
        'stock' => array('name' => 'stock', 'type' => 'xsd:int'),
        'precio' => array('name' => 'precio', 'type' => 'xsd:double'),
        'estado'   => array('name' => 'estado', 'type' => 'xsd:string')
    )
);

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
        'success' => array('name' => 'success', 'type' => 'xsd:boolean'),
        'message' => array('name' => 'message', 'type' => 'xsd:string'),
        'data' => array('name' => 'data', 'type' => 'tns:ProductsArray')
    )
);

// Definimos el método para agregar un usuario
$server->register('addProduct', 
    array('data' => 'tns:InsertProduct'), // Parámetros de entrada
    array('return' => 'tns:ProductsResponse'), // Parámetro de salida
    'urn:product_service',
    false,
    'rpc',
    'encoded',
    'Obtiene todos los productos desde una API REST externa'
);

function addProduct($data) {
    $url = 'http://127.0.0.1:8000/api/productos'; // Cambia esto a la URL de tu API

    // Inicializamos cURL
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['nombre' => $data['nombre'], 'categoria_id' => $data['categoria_id'], 'stock' => $data['stock'], 'precio' => $data['precio'], 'estado' => $data['estado']]));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        $error = curl_error($ch);
        curl_close($ch);
        return [
            'success' => false,
            'message' => 'Error en cURL: ' . $error,
            'data' => []
        ];
    }

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $responseData = json_decode($response, true);

    if ($httpCode == 201 && isset($responseData['success']) && $responseData['success'] === true) {
        $producto = $responseData['data'] ?? [];

        // Validar que sea realmente un array
        if (!is_array($producto)) {
            return [
                'success' => false,
                'message' => 'Formato de datos incorrecto recibido del API',
                'data' => []
            ];
        }

        $productoFinal = [
            'id' => (int)($producto['id'] ?? 0),
            'nombre' => (string)($producto['nombre'] ?? ''),
            'categoria_id' => (int)($producto['categoria_id'] ?? 0),
            'stock' => (int)($producto['stock'] ?? 0),
            'precio' => (string)($producto['precio'] ?? '0.0'),
            'estado' => (string)($producto['estado'] ?? 'A'),
            'created_at' => (string)($producto['created_at'] ?? ''),
            'updated_at' => (string)($producto['updated_at'] ?? ''),
            'categoria' => (string)($producto['categoria']['nombre'] ?? '')
        ];

        return [
            'success' => true,
            'message' => $responseData['message'] ?? 'Producto obtenido exitosamente',
            'data' => [$productoFinal] // opcional: mantener formato tipo lista si SOAP lo espera
        ];

    } else {
        return [
            'success' => false,
            'message' => $responseData['message'] ?? 'Error al obtener producto',
            'data' => []
        ];
    }
}

// Procesamos la solicitud SOAP
$server->service(file_get_contents("php://input"));
?>