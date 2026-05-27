# 🔐 Laboratorio #5 – Seguridad en PHP con OpenSSL

<div align="center">

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)
![OpenSSL](https://img.shields.io/badge/OpenSSL-Cryptography-green?style=for-the-badge)
![XAMPP](https://img.shields.io/badge/XAMPP-Localhost-orange?style=for-the-badge)
![License](https://img.shields.io/badge/Status-Academic-blue?style=for-the-badge)

Proyecto académico desarrollado utilizando **PHP** y **OpenSSL** para implementar mecanismos de seguridad criptográfica.

</div>

---

# 📚 Descripción

Este laboratorio tiene como finalidad aplicar funciones criptográficas utilizando la biblioteca **OpenSSL** en PHP.

Durante el desarrollo del proyecto se trabajó con:

- ✅ Firma digital
- ✅ Verificación de firmas
- ✅ Generación de llaves y certificados
- ✅ Encriptación y desencriptación
- ✅ Algoritmo AES-128-CBC
- ✅ Manejo seguro de mensajes

---

# 🎯 Objetivo

Aplicar el uso de la extensión OpenSSL en PHP para ejecutar funciones criptográficas y comprender su funcionamiento mediante ejemplos prácticos.

---

# 🛠️ Tecnologías Utilizadas

| Tecnología | Uso |
|---|---|
| PHP 8 | Backend |
| OpenSSL | Funciones criptográficas |
| XAMPP | Servidor local |
| HTML5 | Interfaz web |
| AES-128-CBC | Cifrado simétrico |

---

# 📂 Estructura del Proyecto

```bash
ProyectoOpenSSL/
│
├── firma7.php
├── Firmaotra.php
├── FirmaMensaje.php
├── encriptacion.php
│
├── claves/
├── certificados/
│
└── README.md
```

⚙️ Requisitos

Antes de ejecutar el proyecto necesitas:

PHP 8 o superior
XAMPP o WAMP
Extensión OpenSSL habilitada
Navegador web
Visual Studio Code (opcional)
🔧 Habilitar OpenSSL en PHP

Abrir el archivo:

php.ini

Buscar y habilitar:

extension=openssl

Luego reiniciar Apache desde XAMPP.

🚀 Ejecución del Proyecto
1️⃣ Clonar o copiar el proyecto

Mover la carpeta al directorio:

htdocs/
2️⃣ Iniciar Apache

Abrir XAMPP y encender:

Apache
3️⃣ Ejecutar en el navegador
http://localhost/ProyectoOpenSSL/
🔐 Funciones Implementadas
✍️ firma7

Genera una firma digital utilizando una llave privada.

Funciones utilizadas
openssl_sign()
openssl_pkey_get_private()
🛡️ Firmaotra

Implementa otro método de firma y validación utilizando certificados digitales.

Funciones utilizadas
openssl_verify()
openssl_x509_read()
📩 FirmaMensaje

Firma mensajes utilizando algoritmos criptográficos.

Características
Integridad de datos
Autenticación
Validación criptográfica

🔒 Encriptación simple con OpenSSL

Implementa cifrado y descifrado utilizando:

AES-128-CBC

Funciones utilizadas
openssl_encrypt()
openssl_decrypt()
openssl_random_pseudo_bytes()

🧪 Características del Ejercicio Web

El archivo encriptacion.php incluye:

✅ Formulario interactivo
✅ Captura de mensaje
✅ Clave secreta compartida
✅ Generación dinámica de IV
✅ Resultado cifrado en Base64
✅ Descifrado automático
✅ Validación de campos


📸 Evidencias
Durante el laboratorio se documentaron:

Generación de llaves
Certificados digitales
Firmas digitales
Verificación de mensajes
Cifrado y descifrado


Resultados obtenidos
📖 Conceptos Aplicados
Concepto	Descripción
Criptografía Simétrica	Usa la misma clave para cifrar y descifrar
Criptografía Asimétrica	Usa llave pública y privada
Firma Digital	Garantiza autenticidad
Integridad	Evita alteraciones del mensaje
Confidencialidad	Protege la información

✅ Resultados Obtenidos
Implementación correcta de OpenSSL en PHP
Comprensión del funcionamiento de firmas digitales
Uso práctico de cifrado AES
Generación de certificados y llaves
Validación de procesos criptográficos


🧠 Conclusión
Este laboratorio permitió comprender la importancia de la seguridad informática en aplicaciones web modernas.
El uso de OpenSSL en PHP facilita la implementación de mecanismos de:

🔐 Confidencialidad
🛡️ Integridad
✅ Autenticación

Además, se reforzaron conocimientos sobre criptografía simétrica y asimétrica aplicados en entornos reales.

👨‍💻 Autor
Abrahan Tuñon
Francesco Iemma

📚 Universidad Tecnológica de Panamá
💻 Desarrollo de Software VII

👩‍🏫 Docente
Ing. Irina Fong