# Sistema de Login con PHP y MySQL

## Descripción

Este proyecto consiste en un sistema básico de autenticación de usuarios desarrollado con PHP y MySQL. Permite a los usuarios registrarse e iniciar sesión mediante un formulario web.

El sistema valida las credenciales ingresadas por el usuario y consulta la base de datos para verificar la información registrada.

## Tecnologías utilizadas

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- XAMPP

## Estructura del proyecto

El proyecto está compuesto por los siguientes archivos principales:

- conexion.php → Archivo encargado de realizar la conexión con la base de datos.
- registro.php → Permite registrar nuevos usuarios en la base de datos.
- login.php → Verifica las credenciales del usuario para iniciar sesión.
- iniciar-sesion.html → Formulario de inicio de sesión.
- registro.html → Formulario de registro de usuario.
- script.js → Manejo de funcionalidades con JavaScript.
- styles.css → Estilos del sistema.

## Funcionamiento

1. El usuario accede al formulario de registro.
2. Ingresa su correo y contraseña.
3. Los datos se envían al servidor mediante PHP.
4. PHP guarda la información en la base de datos MySQL.
5. Luego el usuario puede iniciar sesión con sus credenciales.

## Requisitos

Para ejecutar el proyecto se requiere:

- Tener instalado XAMPP
- Activar Apache y MySQL
- Colocar el proyecto dentro de la carpeta:

```
htdocs
```

Ejemplo:

```
C:\xampp\htdocs\formulario-login
```

Luego abrir en el navegador:

```
http://localhost/formulario-login
```

## API Endpoints

### Registro de usuario

Método:

POST

URL:

```
http://localhost/formulario-login/registro.php
```

Parámetros:

- correo
- password

### Inicio de sesión

Método:

POST

URL:

```
http://localhost/formulario-login/login.php
```

Parámetros:

- correo
- password

## Autor

Proyecto desarrollado por Maryluz Marin como evidencia académica para la implementación de un sistema de autenticación con PHP y MySQL.
