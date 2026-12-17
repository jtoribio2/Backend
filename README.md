# HABITATE – Aplicación web de gestión y compraventa de viviendas

## 1. Descripción del proyecto

HABITATE es una aplicación web desarrollada en PHP que permite gestionar y consultar anuncios de viviendas. El objetivo principal del proyecto es ofrecer una plataforma donde los usuarios puedan registrarse, iniciar sesión, publicar viviendas, consultar los anuncios disponibles y gestionar sus propias publicaciones.

La aplicación incorpora un sistema de autenticación y autorización con diferentes roles de usuario, recuperación de contraseñas por correo electrónico, inicio de sesión mediante GitHub y un panel de administración protegido.

El proyecto se ha desarrollado utilizando PHP, MySQL/MariaDB, PDO, JavaScript, HTML, CSS y Tailwind CSS.

## 2. Tecnologías utilizadas

- **PHP 8.0.30:** lenguaje principal del backend.
- **MySQL / MariaDB:** sistema de gestión de bases de datos.
- **PDO:** conexión con la base de datos y ejecución de consultas preparadas.
- **HTML5:** estructura de las páginas.
- **CSS3 y Tailwind CSS:** estilos y diseño de la interfaz.
- **JavaScript:** funcionalidades e interacciones del frontend.
- **Composer:** gestión de dependencias PHP.
- **vlucas/phpdotenv:** gestión de variables de entorno.
- **firebase/php-jwt:** generación y validación de JSON Web Tokens.
- **PHPMailer:** envío de correos electrónicos.
- **GitHub OAuth:** autenticación mediante una cuenta de GitHub.
- **Cloudflare Turnstile:** protección de formularios frente a envíos automatizados.
- **Apache:** servidor web utilizado mediante XAMPP.

## 3. Requisitos previos

Para instalar y ejecutar la aplicación es necesario disponer de:

- Windows.
- XAMPP.
- Apache.
- MySQL o MariaDB.
- PHP 8.0 o superior, compatible con las dependencias instaladas.
- Composer.
- Un navegador web actualizado.

El proyecto se ha desarrollado y probado utilizando PHP 8.0.30 y MariaDB 10.4.32.

## 4. Instalación del proyecto

### 4.1. Descargar o copiar el proyecto

Colocar la carpeta del proyecto dentro del directorio `htdocs` de XAMPP.

La ruta utilizada durante el desarrollo es:

`C:\xampp\htdocs\practiques\bakend\nf1\00Continguts\ProjBack\`

La estructura principal del proyecto es:

```text
ProjBack/
│
├── admin/
│
├── assets/
│   └── images/
│
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── captcha.php
│   ├── connect.php
│   ├── github.php
│   ├── jwt.php
│   └── mailer.php
│
├── controller/
│   ├── AuthController.php
│   ├── PasswordResetController.php
│   ├── RestablecerPasswordController.php
│   └── ViviendasController.php
│
├── css/
│
├── errors/
│   ├── 403.php
│   └── 404.php
│
├── js/
│   └── viviendas/
│
├── model/
│   ├── Habitatge.php
│   └── Usuari.php
│
├── views/
│   ├── viviendas/
│   │   └── components/
│   ├── login/
│   │   └── components/
│   ├── registre/
│   │   └── components/
│   ├── viviendas.php
│   ├── login.php
│   ├── registre.php
│   ├── recuperar-password.php
│   └── restablecer-password.php
│
├── vendor/
│
├── .env
├── .env.example
├── .gitignore
├── .htaccess
├── composer.json
├── composer.lock
├── pr2_jtp.sql
├── README.md
└── viviendas.php
```

### 4.2. Iniciar XAMPP

1. Abrir el panel de control de XAMPP.
2. Iniciar Apache.
3. Iniciar MySQL.
4. Comprobar que ambos servicios estén funcionando correctamente.

### 4.3. Crear e importar la base de datos

El proyecto incluye el archivo `pr2_jtp.sql` en la raíz.

Este archivo contiene la estructura de la base de datos, pero no contiene los registros de los usuarios ni de las viviendas.

Para importarlo:

1. Abrir el navegador.
2. Acceder a `http://localhost/phpmyadmin`.
3. Entrar en la pestaña **Importar**.
4. Seleccionar el archivo `pr2_jtp.sql`.
5. Ejecutar la importación.

El propio archivo SQL crea la base de datos `pr2_jtp` y selecciona esta base de datos para ejecutar las instrucciones de creación de tablas.

La base de datos contiene tres tablas:

#### Tabla `usuarios`

Almacena la información de los usuarios registrados.

| Campo | Tipo | Descripción |
|---|---|---|
| id | INT | Identificador único del usuario. |
| nombre | VARCHAR(100) | Nombre del usuario. |
| dni | VARCHAR(9) | DNI del usuario. Puede ser nulo. |
| email | VARCHAR(150) | Correo electrónico. Es único. |
| password | VARCHAR(255) | Contraseña almacenada mediante hash. Puede ser nula para determinados usuarios autenticados mediante GitHub. |
| fecha_registro | TIMESTAMP | Fecha de registro. |
| rol | ENUM | Rol del usuario: `USER` o `ADMIN`. Por defecto, `USER`. |
| github_id | BIGINT UNSIGNED | Identificador de la cuenta de GitHub vinculada. |

Se han establecido índices únicos para el correo electrónico, el DNI y el identificador de GitHub, evitando duplicidades.

#### Tabla `habitatges`

Almacena los anuncios de viviendas publicados en la aplicación.

| Campo | Tipo | Descripción |
|---|---|---|
| id | INT | Identificador único de la vivienda. |
| direccion | VARCHAR(25) | Dirección de la vivienda. |
| descripcio | VARCHAR(25) | Descripción de la vivienda. |
| preu | INT | Precio de la vivienda. |
| dni_propietari | VARCHAR(9) | DNI del usuario propietario del anuncio. |

El campo `dni_propietari` permite identificar al usuario que ha publicado cada vivienda y controlar los permisos de modificación y eliminación.

Se ha decidido que, cuando se elimina un usuario, también se eliminen sus viviendas. De esta manera se evita mantener anuncios asociados a usuarios que ya no forman parte de la aplicación. Esta eliminación se gestiona desde la lógica del backend.

#### Tabla `password_resets`

Gestiona las solicitudes de recuperación de contraseñas.

| Campo | Tipo | Descripción |
|---|---|---|
| id | INT | Identificador único de la solicitud. |
| user_id | INT | Identificador del usuario que solicita la recuperación. |
| token_hash | VARCHAR(255) | Hash del token de recuperación. |
| expires_at | DATETIME | Fecha y hora de caducidad del token. |
| created_at | TIMESTAMP | Fecha de creación de la solicitud. |

Se ha establecido una relación mediante clave foránea entre `password_resets.user_id` y `usuarios.id`, con eliminación en cascada (`ON DELETE CASCADE`).

También se han establecido restricciones únicas para evitar que un usuario tenga varias solicitudes simultáneas y para impedir duplicidades de tokens.

### 4.4. Instalar las dependencias

Abrir una terminal en la raíz del proyecto y ejecutar:

```bash
composer install
```

Este comando instalará las dependencias definidas en `composer.json` y generará o actualizará la carpeta `vendor/`.

### 4.5. Configurar las variables de entorno

El proyecto utiliza un archivo `.env` para centralizar las variables de configuración y evitar tener credenciales y datos sensibles directamente escritos en el código fuente.

En la raíz del proyecto se encuentra el archivo `.env.example`.

Para configurarlo:

1. Copiar `.env.example`.
2. Renombrar la copia a `.env`.
3. Revisar las variables de configuración.
4. Introducir los valores correspondientes al entorno donde se ejecutará la aplicación.

Entre las variables configuradas se encuentran:

- Datos de conexión a MySQL.
- Configuración de JWT.
- Credenciales de GitHub OAuth.
- Configuración SMTP para el envío de correos.
- Claves de Cloudflare Turnstile.
- URL base de la aplicación.

Las credenciales deben corresponder al entorno en el que se vaya a ejecutar el proyecto.

**Importante:** el archivo `.env` contiene información sensible y no debe publicarse en repositorios públicos. El archivo `.gitignore` está configurado para excluirlo del control de versiones, manteniendo `.env.example` como plantilla de configuración.

En este proyecto académico se facilita una plantilla para simplificar la configuración y las pruebas del profesor. Las credenciales reales deben mantenerse protegidas y sustituirse por las propias del entorno de ejecución.

### 4.6. Configurar GitHub OAuth

Para utilizar el inicio de sesión mediante GitHub es necesario disponer de una aplicación OAuth registrada en GitHub.

Se deben configurar:

- Client ID.
- Client Secret.
- URL de autorización y callback correspondiente a la configuración del proyecto.

Las credenciales deben introducirse en las variables de entorno correspondientes del archivo `.env`.

La URL de callback debe coincidir con la configurada en la aplicación OAuth de GitHub.

### 4.7. Configurar el envío de correos

La aplicación utiliza PHPMailer para enviar los correos de recuperación de contraseñas.

Es necesario configurar en el archivo `.env` los parámetros SMTP:

- Servidor SMTP.
- Puerto.
- Usuario.
- Contraseña o credencial de aplicación.
- Tipo de cifrado.
- Dirección y nombre del remitente.

Para Gmail se puede utilizar el servidor SMTP correspondiente y una contraseña de aplicación, siempre que la cuenta tenga habilitada esta opción.

### 4.8. Configurar Cloudflare Turnstile

La aplicación utiliza Cloudflare Turnstile para proteger determinados formularios frente a bots y envíos automatizados.

Es necesario disponer de una clave pública (`Site Key`) y una clave privada (`Secret Key`) obtenidas desde el panel de Cloudflare Turnstile.

Ambas claves deben configurarse en las variables de entorno correspondientes.

### 4.9. Comprobar la ruta base

El proyecto centraliza la ruta principal mediante la constante `BASE_PATH`, definida en `config/app.php`.

Esta decisión permite generar rutas consistentes hacia archivos, recursos y páginas independientemente de la ubicación desde la que se incluyan los componentes.

Si se instala el proyecto en una ruta diferente, será necesario actualizar esta configuración.

### 4.10. Acceder a la aplicación

Una vez completados los pasos anteriores, abrir el navegador y acceder a:

`http://localhost/practiques/bakend/nf1/00Continguts/ProjBack/`

Apache debe estar iniciado y la base de datos debe estar disponible para que la aplicación funcione correctamente.

## 5. Arquitectura y organización del proyecto

Se ha decidido organizar la aplicación siguiendo una separación de responsabilidades entre modelos, controladores y vistas.

### 5.1. Model

La carpeta `model/` contiene las clases encargadas de gestionar el acceso a los datos.

Cada modelo agrupa las operaciones relacionadas con su entidad, incluyendo las consultas SQL necesarias para:

- Consultar registros.
- Insertar nuevos registros.
- Modificar información.
- Eliminar registros.
- Buscar información mediante identificadores o criterios específicos.

Las consultas se realizan utilizando PDO y consultas preparadas para reducir el riesgo de inyección SQL.

Modelos principales:

- `Habitatge.php`: operaciones relacionadas con las viviendas.
- `Usuari.php`: operaciones relacionadas con los usuarios.

### 5.2. Controller

La carpeta `controller/` contiene la lógica de control de la aplicación.

Los controladores reciben las peticiones, validan los datos, comprueban los permisos, llaman a los modelos y deciden qué respuesta o redirección corresponde.

Controladores principales:

- `ViviendasController.php`: gestión de las viviendas, creación, edición, eliminación y paginación.
- `AuthController.php`: registro, inicio y cierre de sesión, autenticación y gestión de GitHub OAuth.
- `PasswordResetController.php`: solicitud de recuperación de contraseña.
- `RestablecerPasswordController.php`: validación del token y establecimiento de una nueva contraseña.

### 5.3. Config

La carpeta `config/` centraliza las configuraciones y servicios comunes:

- `connect.php`: conexión con MySQL mediante PDO.
- `app.php`: configuración de la ruta base del proyecto.
- `auth.php`: funciones relacionadas con la autenticación y validación de sesiones.
- `jwt.php`: configuración y gestión de los tokens JWT.
- `github.php`: configuración de GitHub OAuth.
- `captcha.php`: configuración de Cloudflare Turnstile.
- `mailer.php`: configuración y envío de correos electrónicos.

### 5.4. Views

La carpeta `views/` contiene las vistas que representan la interfaz de usuario.

Se ha decidido modularizar las vistas más grandes mediante carpetas de componentes. De esta manera, cada vista puede incluir sus propios elementos reutilizables sin tener que repetir el mismo código HTML.

Por ejemplo:

- Componentes de viviendas.
- Componentes del formulario de inicio de sesión.
- Componentes del registro.
- Componentes de administración.

Esta organización facilita el mantenimiento y la reutilización del código.

### 5.5. JavaScript

La carpeta `js/` contiene los scripts JavaScript utilizados en el frontend.

Se ha separado el código JavaScript del HTML y PHP para mantener una estructura más limpia y facilitar el mantenimiento de las funcionalidades interactivas.

### 5.6. CSS y recursos

- `css/`: hojas de estilo de la aplicación.
- `assets/`: imágenes, logotipos y otros recursos estáticos.

### 5.7. Admin

La carpeta `admin/` contiene las páginas y funcionalidades destinadas a la administración.

El acceso está protegido desde el backend mediante comprobaciones del rol del usuario. No basta con ocultar los enlaces en la interfaz: las operaciones administrativas también verifican los permisos en el servidor.

### 5.8. Errors

La carpeta `errors/` contiene las páginas personalizadas de error:

- `403.php`: acceso prohibido.
- `404.php`: recurso no encontrado.

## 6. Decisiones de diseño y funcionamiento

Durante el desarrollo se han tomado diferentes decisiones para mejorar la seguridad, la organización y la mantenibilidad del proyecto.

### 6.1. Separación de responsabilidades

Se ha optado por separar modelos, controladores, vistas y configuración para evitar mezclar consultas SQL, lógica de negocio y presentación.

Esto facilita localizar errores, mantener el código y ampliar funcionalidades.

### 6.2. Conexión mediante PDO

La conexión a la base de datos se centraliza en `config/connect.php`.

Se utiliza PDO con consultas preparadas y gestión de errores mediante excepciones.

Las credenciales de conexión se obtienen del archivo `.env`, evitando escribirlas directamente en los archivos PHP.

### 6.3. Gestión de rutas mediante BASE_PATH

Se ha creado una constante `BASE_PATH` para centralizar la ruta raíz de la aplicación.

Esta decisión evita que las rutas relativas cambien dependiendo de desde dónde se incluya una vista o un componente.

### 6.4. Autenticación mediante JWT

La autenticación utiliza JSON Web Tokens (JWT) para gestionar las sesiones.

Los tokens se generan y validan desde el backend y se almacenan en una cookie denominada `access_token`.

Se ha implementado también una opción «Remember me» para mantener la sesión durante un periodo más prolongado.

- **Sesión normal:** utiliza la duración configurada para los tokens de inicio de sesión.
- **Remember me:** los tokens tienen una duración de 30 días.

De esta forma, el usuario puede decidir si quiere mantener su sesión iniciada durante más tiempo.

### 6.5. Contraseñas protegidas mediante hash

Las contraseñas de los usuarios no se almacenan en texto plano.

Se utiliza el sistema de hash seguro de PHP (`password_hash`) y la verificación se realiza mediante `password_verify`.

Esta decisión evita guardar directamente las contraseñas originales en la base de datos.

### 6.6. Inicio de sesión con GitHub OAuth

Se ha incorporado la posibilidad de registrarse e iniciar sesión mediante una cuenta de GitHub.

También se ha contemplado el caso en el que el correo electrónico obtenido de GitHub ya exista en la aplicación.

En ese supuesto, se ha decidido vincular la cuenta de GitHub al usuario existente, en lugar de crear una segunda cuenta con el mismo correo electrónico.

Esto permite mantener una única cuenta de usuario y utilizar diferentes métodos de autenticación.

### 6.7. Protección mediante Cloudflare Turnstile

Se ha integrado Cloudflare Turnstile para añadir una capa de protección frente a bots y envíos automatizados en los formularios correspondientes.

La validación se realiza también desde el backend, evitando depender exclusivamente de la comprobación del frontend.

### 6.8. Recuperación de contraseñas

Se ha implementado un sistema de recuperación de contraseñas mediante correo electrónico.

El funcionamiento es el siguiente:

1. El usuario solicita recuperar su contraseña.
2. El sistema genera un token aleatorio.
3. Se almacena en la base de datos el hash del token, no el token original.
4. Se envía un enlace de recuperación por correo electrónico.
5. El usuario accede al enlace y establece una nueva contraseña.
6. El token tiene una caducidad de 30 minutos.
7. Una vez utilizado correctamente, la solicitud de recuperación deja de ser válida.

Este sistema evita almacenar tokens de recuperación en texto plano y limita el tiempo durante el que pueden utilizarse.

### 6.9. Roles y permisos

La aplicación dispone de dos roles:

- `USER`: usuario normal.
- `ADMIN`: administrador.

Se han establecido las siguientes reglas:

| Acción | Usuario no autenticado | USER | ADMIN |
|---|---|---|---|
| Consultar viviendas | Sí | Sí | Sí |
| Crear viviendas | No | Sí | Sí |
| Modificar viviendas propias | No | Sí | Sí |
| Modificar viviendas de otros usuarios | No | No | Sí |
| Eliminar viviendas propias | No | Sí | Sí |
| Eliminar viviendas de otros usuarios | No | No | Sí |
| Acceder al panel de administración | No | No | Sí |

Las comprobaciones de permisos se realizan en el backend para evitar que un usuario pueda ejecutar acciones no autorizadas manipulando directamente las peticiones.

### 6.10. Eliminación de usuarios y viviendas

Se ha decidido que cuando se elimina un usuario también se eliminen sus anuncios de viviendas.

La finalidad es evitar que queden anuncios publicados por usuarios que ya no pertenecen a la plataforma.

Esta operación se gestiona desde la lógica de la aplicación.

### 6.11. Seguridad mediante .htaccess

Se ha configurado un archivo `.htaccess` en la raíz del proyecto para añadir medidas de protección y controlar el comportamiento de Apache.

Entre las medidas implementadas se encuentran:

- Deshabilitar la visualización del contenido de los directorios.
- Establecer `viviendas.php` como página de entrada.
- Bloquear el acceso directo a `.env` y otros archivos de configuración sensibles.
- Bloquear el acceso directo a determinados archivos PHP de configuración.
- Configurar páginas personalizadas para los errores 403 y 404.
- Incorporar una protección básica frente al hotlinking de imágenes.

Estas reglas requieren que Apache tenga habilitado el módulo `mod_rewrite` cuando se utilizan las reglas de reescritura.

### 6.12. Modularización de componentes

Se ha decidido dividir las vistas grandes en componentes más pequeños.

Esto permite reutilizar elementos, reducir duplicaciones y facilitar las modificaciones de la interfaz sin tener que alterar toda la vista.

### 6.13. Gestión de la paginación

La aplicación permite seleccionar cuántas viviendas se muestran por página.

Las opciones disponibles son:

- 5 viviendas.
- 10 viviendas.
- 15 viviendas.
- 20 viviendas.

La paginación se gestiona desde el backend para limitar los registros consultados y facilitar la navegación entre resultados.

## 7. Funcionalidades principales

### Usuarios

- Registro de nuevos usuarios.
- Inicio de sesión mediante correo electrónico y contraseña.
- Inicio de sesión mediante GitHub.
- Vinculación de cuentas existentes con GitHub.
- Cierre de sesión.
- Opción para recordar la sesión.
- Recuperación de contraseñas mediante correo electrónico.
- Validación de datos y protección de formularios.

### Gestión de viviendas

- Consulta de todos los anuncios disponibles.
- Creación de viviendas por usuarios autenticados.
- Edición de viviendas propias.
- Eliminación de viviendas propias.
- Gestión de permisos para evitar modificaciones no autorizadas.
- Paginación y selección del número de viviendas mostradas.

### Administración

- Acceso exclusivo para usuarios con rol `ADMIN`.
- Consulta y gestión de usuarios.
- Modificación de información de usuarios.
- Cambio de roles.
- Eliminación de usuarios.
- Gestión de viviendas de cualquier propietario.

## 8. Seguridad

Se han aplicado diferentes medidas de seguridad durante el desarrollo:

- Contraseñas almacenadas mediante hash.
- Consultas preparadas con PDO.
- Autenticación mediante JWT.
- Validación de permisos desde el backend.
- Tokens de recuperación almacenados mediante hash y con caducidad.
- Variables sensibles centralizadas en `.env`.
- Protección de archivos mediante `.htaccess`.
- Protección de formularios mediante Cloudflare Turnstile.
- Validación de datos recibidos desde formularios.
- Restricciones de unicidad en campos importantes de la base de datos.

El archivo `.env` debe mantenerse fuera del repositorio y no debe compartirse públicamente.

## 9. Pruebas y comprobaciones

Para comprobar el funcionamiento de la aplicación se pueden realizar las siguientes pruebas:

1. Registrar un usuario nuevo.
2. Iniciar sesión con sus credenciales.
3. Comprobar que las contraseñas se almacenan mediante hash.
4. Crear una vivienda.
5. Consultar los anuncios publicados.
6. Modificar una vivienda propia.
7. Intentar modificar una vivienda perteneciente a otro usuario.
8. Comprobar que un usuario normal no puede acceder al panel de administración.
9. Iniciar sesión mediante GitHub.
10. Comprobar la vinculación de una cuenta GitHub con un correo ya registrado.
11. Solicitar la recuperación de una contraseña.
12. Comprobar la caducidad y validación del token de recuperación.
13. Comprobar la opción «Remember me».
14. Comprobar las páginas de error 403 y 404.
15. Comprobar que los archivos sensibles no son accesibles directamente desde el navegador.

## 10. Consideraciones finales

HABITATE se ha desarrollado con una arquitectura modular y separada por responsabilidades, buscando facilitar el mantenimiento y la ampliación futura de la aplicación.

Se ha priorizado la seguridad en la autenticación, el almacenamiento de contraseñas, la gestión de permisos y el acceso a los recursos.

La estructura permite añadir nuevas funcionalidades sin tener que modificar toda la aplicación y facilita la reutilización de componentes.

El proyecto se ha desarrollado con fines académicos y de aprendizaje, aplicando conceptos de backend, bases de datos, autenticación, autorización, seguridad y desarrollo web.

## 11. Carga de datos de demostración (Seed)

El proyecto HABITATE incorpora un sistema de Seed que permite rellenar automáticamente la base de datos con información ficticia para disponer de una versión de demostración de la aplicación.

El Seed crea usuarios, viviendas y fotografías, sin necesidad de introducir manualmente los registros en la base de datos.

### 11.1. Estructura de los archivos

Los archivos del Seed se encuentran organizados de la siguiente manera:

```text
ProjBack/
├── database/
│   └── seeds/
│       ├── seed.php
│       ├── usuarios.seed.php
│       └── habitatges.seed.php
│
└── uploads/
    └── viviendas/
```

Cada archivo tiene una responsabilidad:

- `seed.php`: archivo principal que controla la ejecución de los diferentes Seeds.
- `usuarios.seed.php`: crea los usuarios de demostración.
- `habitatges.seed.php`: crea las viviendas y descarga sus fotografías.

### 11.2. Datos que se generan

Al ejecutar el Seed se crean:

- 1 administrador de demostración.
- 3 usuarios normales.
- 30 viviendas ficticias.
- Hasta 60 fotografías de viviendas.

Las viviendas se distribuyen entre los tres usuarios normales, de manera que cada usuario dispone de anuncios propios.

### 11.3. Fotografías de demostración

Las fotografías se descargan directamente desde URLs externas de Pexels, sin necesidad de almacenar previamente los archivos originales dentro del proyecto.

El proceso realiza las siguientes operaciones:

1. Descarga las fotografías mediante cURL.
2. Comprueba que los archivos descargados sean imágenes válidas.
3. Procesa las imágenes mediante la extensión GD.
4. Convierte las fotografías al formato WebP.
5. Guarda los archivos dentro de `uploads/viviendas/{id}/`.
6. Registra las rutas relativas en la tabla `habitatge_fotos`.

Si alguna descarga falla o el archivo no es una imagen válida, se omite esa fotografía y el proceso continúa con las siguientes.

Por tanto, el número final de fotografías puede ser inferior a 60 si alguna URL externa deja de estar disponible.

### 11.4. Requisitos para ejecutar el Seed

Antes de ejecutar el proceso es necesario comprobar que:

- Apache y MySQL están disponibles.
- La base de datos `pr2_jtp` está creada y configurada.
- El archivo `.env` contiene los datos de conexión correctos.
- Las dependencias de Composer están instaladas.
- PHP tiene habilitadas las extensiones cURL y GD.
- GD dispone de soporte para WebP.
- El usuario de MySQL tiene permisos para insertar registros.

### 11.5. Cómo ejecutar el Seed

El Seed se ejecuta desde la terminal de Windows, utilizando la carpeta raíz del proyecto.

**Ruta del proyecto:**

```text
C:\xampp\htdocs\practiques\bakend\nf1\00Continguts\ProjBack
```

Primero, abrir una terminal CMD y situarse en dicha carpeta:

```cmd
cd /d C:\xampp\htdocs\practiques\nf1\00Continguts\ProjBack
```

Si la ruta real de instalación es la utilizada durante el desarrollo, con el directorio `bakend` incluido, utilizar:

```cmd
cd /d C:\xampp\htdocs\practiques\bakend\nf1\00Continguts\ProjBack
```

Una vez dentro de la carpeta raíz del proyecto, ejecutar:

```cmd
php db/seeds/seed.php
```

El comando ejecuta el archivo principal, que se encarga de cargar primero los usuarios y después las viviendas y sus fotografías.

El resultado se muestra directamente en la terminal, indicando los registros creados, las fotografías descargadas y las posibles imágenes omitidas.

### 11.6. Credenciales de acceso de demostración

El Seed crea un administrador y tres usuarios normales.

**Administrador**

| Campo | Valor |
|---|---|
| Correo electrónico | `admin@habitate-demo.com` |
| Contraseña | `HabitateDemo2026!` |
| Rol | `ADMIN` |

**Usuarios normales**

| Usuario | Correo electrónico |
|---|---|
| Carlos Martínez | `carlos@habitate-demo.com` |
| Laura Fernández | `laura@habitate-demo.com` |
| David Rodríguez | `david@habitate-demo.com` |

Los tres usuarios normales utilizan la misma contraseña:

`HabitateDemo2026!`

Las contraseñas se almacenan en la base de datos mediante `password_hash()` y se verifican durante el inicio de sesión mediante `password_verify()`.

**Importante:** estas credenciales son exclusivamente para demostraciones y pruebas. No deben utilizarse en una instalación pública con información real.

### 11.7. Control de duplicados y ejecución

El archivo principal `seed.php` comprueba si la base de datos ya contiene usuarios o viviendas antes de iniciar la carga.

Si encuentra registros, detiene la ejecución para evitar duplicar información.

Además, utiliza transacciones PDO para mantener la consistencia de las operaciones sobre la base de datos.

Si se produce un error general durante la creación de las viviendas, se ejecuta un rollback y se eliminan los archivos de imagen creados durante esa ejecución.

Para volver a cargar los datos desde cero es necesario vaciar previamente las tablas correspondientes, respetando el orden de las relaciones mediante claves foráneas.

### 11.8. Consideraciones para el despliegue

El Seed está pensado para preparar una instalación de demostración.

En un despliegue real debe ejecutarse de forma controlada y únicamente cuando se quiera generar una base de datos de prueba.

No se recomienda ejecutarlo automáticamente en una base de datos que contenga información real de usuarios o viviendas.

Las fotografías dependen de la disponibilidad de las URLs externas y, por tanto, necesitan conexión a Internet durante la ejecución del Seed.