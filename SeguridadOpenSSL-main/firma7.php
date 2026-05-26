<?php
// Datos que se quieren firmar:
$datos = 'Este texto será firmado. Thanks for your attention :)';

/* SOLUCIÓN AL ERROR DE RUTA:
  En lugar de apuntar a C:/Program Files/..., moveremos el archivo openssl.cfg 
  a la misma carpeta de este script y usamos __DIR__ para una ruta dinámica.
*/
$rutaConfig = __DIR__ . '/openssl.cfg'; 

// A continuación el array de configuración para la creación del juego de claves
$configArgs = array(
    'config' => $rutaConfig,
    'private_key_bits' => 2048,
    'private_key_type' => OPENSSL_KEYTYPE_RSA
);

$resourceNewKeyPair = openssl_pkey_new($configArgs);

if (!$resourceNewKeyPair) {
    echo '<b>Error en openssl_pkey_new:</b> Puede que tengas problemas con la ruta indicada en el array de configuración o falte la sección [ v3_ca ]<br>';
    while ($msg = openssl_error_string()) { echo $msg . "<br>\n"; }
    exit;
}

// Obtengo del recurso $resourceNewKeyPair la clave publica como un string 
$details = openssl_pkey_get_details($resourceNewKeyPair);
$publicKeyPem = $details['key'];

// Obtengo la clave privada como string dentro de la variable $privateKeyPem
if (!openssl_pkey_export($resourceNewKeyPair, $privateKeyPem, NULL, $configArgs)) {
    echo '<b>Error en openssl_pkey_export:</b><br>';
    while ($msg = openssl_error_string()) { echo $msg . "<br>\n"; }
    exit;
}

// Asegurar que la carpeta 'keys' exista para evitar errores de escritura
if (!is_dir('keys')) {
    mkdir('keys', 0777, true);
}

// Guardo la clave publica y privada en disco:
file_put_contents('keys/private_key.pem', $privateKeyPem);
file_put_contents('keys/public_key.pem', $publicKeyPem);

// Verificación de lectura del archivo generado:
$privateKeyPem = file_get_contents('keys/private_key.pem');

// Obtengo la clave privada como resource desde el string
$resourcePrivateKey = openssl_get_privatekey($privateKeyPem);

// Crear la firma dentro de la variable $firma usando SHA-256
if (!openssl_sign($datos, $firma, $resourcePrivateKey, OPENSSL_ALGO_SHA256)) {
    echo '<b>Error en openssl_sign:</b><br>';
    while ($msg = openssl_error_string()) { echo $msg . "<br>\n"; }
    exit;
}

// Guardar la firma en disco:
file_put_contents('keys/signature.dat', $firma);

// Comprobar la firma
// Nota: Es más seguro y estándar usar la constante OPENSSL_ALGO_SHA256 aquí también
$verificacion = openssl_verify($datos, $firma, $publicKeyPem, OPENSSL_ALGO_SHA256);

echo "<h2>Resultado de la verificación:</h2>";
if ($verificacion === 1) {
    echo '<span style="color:green; font-weight:bold;">La firma es válida y los datos son confiables.</span>';
} elseif ($verificacion === 0) {
    echo '<span style="color:red; font-weight:bold;">La firma es inválida y/o los datos fueron alterados.</span>';
} else {
    echo '<span style="color:orange; font-weight:bold;">Error al verificar la firma: </span>' . openssl_error_string();
}