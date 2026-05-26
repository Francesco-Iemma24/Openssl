<?php

// 1. Intentar detectar si ya existe un archivo válido
$archivoCnf = __DIR__ . '/openssl.cnf';
$archivoCfg = __DIR__ . '/openssl.cfg';

if (file_exists($archivoCnf)) {
    $rutaConfig = $archivoCnf;
} elseif (file_exists($archivoCfg)) {
    $rutaConfig = $archivoCfg;
} else {
    // Si no existe ninguno, el script CREA automáticamente un openssl.cfg limpio
    $rutaConfig = $archivoCfg;
    $contenidoConfig = "[ req ]\n"
                     . "default_bits = 2048\n"
                     . "distinguished_name = req_distinguished_name\n"
                     . "x509_extensions = v3_ca\n\n"
                     . "[ req_distinguished_name ]\n"
                     . "countryName = PA\n\n"
                     . "[ v3_ca ]\n"
                     . "subjectKeyIdentifier=hash\n"
                     . "authorityKeyIdentifier=keyid:always,issuer\n"
                     . "basicConstraints = critical,CA:true\n";
    
    file_put_contents($rutaConfig, $contenidoConfig);
}

// 2. Definimos los argumentos con la ruta confirmada
$configArgs = array(
    'config' => $rutaConfig,
    'private_key_bits' => 2048,
    'private_key_type' => OPENSSL_KEYTYPE_RSA
);

// 3. Generar la clave privada
$pkey = openssl_pkey_new($configArgs); 

if (!$pkey) {
    die("Error al generar las llaves privadas: " . openssl_error_string());
}

// 4. Datos requeridos para el certificado (Distinguished Name)
$dn = array(
    "countryName"            => "PA",             // Código de país (2 letras)
    "stateOrProvinceName"    => "Panama",         // Provincia o Estado
    "localityName"           => "Panama",         // Ciudad o Localidad
    "organizationName"       => "Mi Empresa S.A.",// Nombre de la organización
    "organizationalUnitName" => "Sistemas",       // Departamento/Sección
    "commonName"             => "localhost"       // Nombre del dominio o entidad
);

// 5. Generar el CSR (Notar que pasamos $configArgs en el cuarto parámetro)
$csr = openssl_csr_new($dn, $pkey, null, $configArgs);

if (!$csr) {
    die("Error al generar el CSR: " . openssl_error_string());
} else {
    echo "<h3 style='color:green;'>¡El CSR se ha creado exitosamente en memoria!</h3>";
    
    // Exportar e imprimir el CSR en pantalla para verificarlo
    if (openssl_csr_export($csr, $csrTexto)) {
        echo "<pre style='background: #222; color: #0f0; padding: 15px; border-radius: 5px; font-family: monospace; overflow-x: auto;'>" . htmlspecialchars($csrTexto) . "</pre>";
    }
}
?>