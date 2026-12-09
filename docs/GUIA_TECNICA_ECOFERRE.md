# EcoFerre
## Guía técnica del sistema

**Proyecto:** EcoFerre — Ferretería y Energía Sustentable  
**Arquitectura:** Modelo-Vista-Controlador (MVC)  
**Base de datos:** ecoferre_db  
**Motor de base de datos:** MySQL/MariaDB

---

# 1. Base de datos

La base de datos `ecoferre_db` almacena la información necesaria para administrar usuarios, credenciales, clientes, categorías, productos y facturación.

## 1.1 Tablas

| Tabla | Descripción |
|---|---|
| categorias | Categorías de productos, descripciones, porcentajes de recargo e imágenes. |
| productos | Productos, códigos, precios, existencias, unidades de medida e imágenes. |
| clientes | Información personal y NIT de los clientes. |
| usuarios | Datos personales de los usuarios del sistema. |
| credenciales | Acceso al sistema, contraseñas cifradas, roles y estados de las cuentas. |
| facturas | Encabezados de facturas, datos de facturación, fechas, totales y estados. |
| detalle_factura | Productos incluidos en cada factura, cantidades, precios y subtotales. |

## 1.2 Estructura de las tablas

### categorias

- `id`: identificador principal, autoincremental.
- `nombre`: nombre único de la categoría.
- `descripcion`: descripción de la categoría.
- `porcentaje_recargo`: porcentaje de recargo aplicado.
- `imagen`: referencia a la imagen de la categoría.

### productos

- `id`: identificador principal, autoincremental.
- `codigo`: código único del producto.
- `nombre`: nombre del producto.
- `descripcion`: descripción del producto.
- `precio_compra`: precio de compra.
- `precio_venta`: precio de venta.
- `stock`: existencia disponible.
- `unidad_medida`: unidad de medida.
- `categoria_id`: referencia a la categoría.
- `imagen`: referencia a la imagen del producto.

### clientes

- `nit`: identificador principal del cliente.
- `nombres`: nombres del cliente.
- `apellidos`: apellidos del cliente.
- `telefono`: número telefónico.

### usuarios

- `id`: identificador principal, autoincremental.
- `nombres`: nombres del usuario.
- `apellidos`: apellidos del usuario.
- `telefono`: número telefónico.

### credenciales

- `id`: identificador principal, autoincremental.
- `usuario_id`: referencia al registro personal del usuario.
- `nombre_usuario`: nombre de acceso único.
- `password_hash`: contraseña almacenada mediante hash.
- `rol`: perfil de acceso, administrador o usuario.
- `estado`: estado de la cuenta: pendiente, activo o rechazado.
- `fecha_creacion`: fecha de creación de las credenciales.

### facturas

- `id`: identificador principal, autoincremental.
- `numero_factura`: número único de factura.
- `fecha`: fecha y hora de emisión.
- `cliente_id`: referencia al NIT del cliente.
- `nit_facturacion`: NIT utilizado para facturar.
- `nombre_facturacion`: nombre utilizado para facturar.
- `telefono_facturacion`: teléfono de facturación.
- `total`: importe total.
- `estado`: estado de la factura, EMITIDA o ANULADA.

### detalle_factura

- `id`: identificador principal, autoincremental.
- `factura_id`: referencia a la factura.
- `producto_id`: referencia al producto.
- `cantidad`: cantidad facturada.
- `precio_unitario`: precio unitario aplicado.
- `subtotal`: importe del detalle.

## 1.3 Relaciones entre tablas

| Tabla de origen | Campo | Tabla relacionada | Campo relacionado |
|---|---|---|---|
| credenciales | usuario_id | usuarios | id |
| productos | categoria_id | categorias | id |
| facturas | cliente_id | clientes | nit |
| detalle_factura | factura_id | facturas | id |
| detalle_factura | producto_id | productos | id |

## 1.4 Reglas de integridad referencial

Las relaciones utilizan reglas de integridad referencial para proteger la información:

- **ON UPDATE CASCADE:** los cambios en las claves referenciadas se propagan a los registros relacionados.
- **ON DELETE SET NULL:** permite que la referencia `usuario_id` de las credenciales quede en NULL cuando se elimina directamente un usuario mediante la regla de la clave foránea.
- **Eliminación controlada de usuarios:** el método `Usuario::eliminar()` elimina primero las credenciales asociadas y después el usuario, dentro de una transacción. Si ocurre un error, los cambios se revierten.
- **ON DELETE RESTRICT:** impide eliminar registros que todavía tienen registros dependientes.

Estas reglas y operaciones ayudan a mantener la integridad de la información relacionada.


# 2. Arquitectura del sistema

EcoFerre utiliza el patrón de arquitectura Modelo-Vista-Controlador (MVC), que permite separar las responsabilidades del sistema.

## 2.1 Modelo

Los modelos se encuentran en `app/models`.

Su responsabilidad es gestionar el acceso a los datos y las operaciones relacionadas con la base de datos.

Modelos identificados:

- Autenticacion
- Categoria
- Cliente
- Conexion
- Factura
- Producto
- Usuario

## 2.2 Vista

Las vistas se encuentran en `app/views`.

Su responsabilidad es presentar la información al usuario mediante formularios, tablas, páginas y elementos de navegación.

Las vistas están organizadas por módulos:

- auth: inicio de sesión.
- carrito: carrito de compras.
- clientes: administración de clientes.
- facturacion: proceso de facturación.
- facturas: consulta, detalle e impresión de facturas.
- home: página principal.
- layouts: encabezados, pies de página y estructura general.
- productos: administración de productos.
- tienda: catálogo y tienda.
- usuarios: administración de usuarios y asignación de accesos.

## 2.3 Controlador

Los controladores se encuentran en `app/controllers`.

Su responsabilidad es recibir las solicitudes, ejecutar las operaciones correspondientes mediante los modelos y seleccionar las vistas que presentan los resultados.

Controladores identificados:

- AutenticacionController
- CarritoController
- ClientesController
- FacturacionController
- FacturasController
- HomeController
- ProductosController
- TiendaController
- UsuariosController

## 2.4 Enrutamiento

El archivo `routes/web.php` centraliza el procesamiento de las rutas del sistema.

El archivo principal `index.php` sirve como punto de entrada de la aplicación y permite cargar el enrutamiento correspondiente.

## 2.5 Autorización

La clase `Autorizacion`, ubicada en `app/core/Autorizacion.php`, centraliza las reglas de acceso a las rutas que requieren privilegios de administrador.

El sistema diferencia los roles:

- Administrador: puede acceder a las operaciones administrativas autorizadas.
- Usuario: dispone de acceso limitado a las funciones permitidas.

## 2.6 Estructura principal de carpetas

- `app/controllers`: controladores.
- `app/core`: componentes centrales, incluida la autorización.
- `app/models`: modelos y acceso a datos.
- `app/views`: interfaces y páginas del sistema.
- `assets/css`: hojas de estilo.
- `assets/images`: imágenes.
- `assets/js`: código JavaScript.
- `assets/vendor`: bibliotecas locales.
- `config`: configuración de la conexión a la base de datos.
- `docs`: documentación técnica y API.
- `routes`: definición de rutas.
- `tests`: pruebas automatizadas.
- `vendor`: dependencias administradas por Composer.

---


# 3. Módulos funcionales del sistema

## 3.1 Inicio de sesión y autenticación

Permite que los usuarios ingresen al sistema mediante sus credenciales.

Funciones principales:

- Validación del nombre de usuario y contraseña.
- Verificación del estado de la cuenta.
- Identificación del rol del usuario.
- Inicio y cierre de sesión.
- Protección de las rutas según los permisos.

## 3.2 Administración de usuarios

Permite gestionar los datos personales de los usuarios del sistema.

Funciones principales:

- Consultar usuarios.
- Registrar usuarios.
- Editar información personal.
- Eliminar usuarios.
- Asignar credenciales de acceso.
- Desactivar y reactivar cuentas.

## 3.3 Administración de clientes

Permite gestionar la información de los clientes.

Funciones principales:

- Consultar clientes.
- Registrar clientes.
- Editar información.
- Eliminar registros.

Los clientes se identifican mediante su NIT.

## 3.4 Administración de categorías

Permite organizar los productos de acuerdo con sus categorías.

La tabla `categorias` almacena el nombre, descripción, porcentaje de recargo e imagen de cada categoría.

## 3.5 Administración de productos

Permite gestionar el catálogo de productos.

Funciones principales:

- Consultar productos.
- Registrar productos.
- Editar información.
- Eliminar productos.
- Administrar precios y existencias.
- Asociar productos con categorías.
- Gestionar imágenes de productos.

## 3.6 Tienda y catálogo

Presenta los productos disponibles para su consulta y selección.

Incluye la navegación del catálogo y las funciones relacionadas con el carrito de compras.

## 3.7 Carrito de compras

Permite gestionar los productos seleccionados para una compra antes de realizar la facturación.

## 3.8 Facturación

Permite registrar las operaciones de venta y generar facturas.

Funciones principales:

- Ingresar el NIT del cliente.
- Consultar automáticamente los datos del cliente registrado.
- Registrar los datos de facturación.
- Procesar los productos y cantidades.
- Calcular subtotales y total.
- Registrar la factura y sus detalles.
- Actualizar las existencias de los productos.

## 3.9 Consulta e impresión de facturas

Permite consultar las facturas registradas, visualizar sus detalles e imprimirlas.

La base de datos contempla los estados EMITIDA y ANULADA.

---


# 4. Seguridad del sistema

EcoFerre incorpora diferentes mecanismos para proteger la información y controlar el acceso a sus funciones.

## 4.1 Autenticación

El sistema verifica las credenciales ingresadas por el usuario antes de permitir el acceso.

Las contraseñas se almacenan mediante funciones de hash seguro y se verifican utilizando password_verify().

## 4.2 Control de autorización

La clase `Autorizacion`, ubicada en `app/core/Autorizacion.php`, centraliza las reglas de acceso.

El sistema identifica dos roles:

- Administrador: puede ejecutar las operaciones administrativas autorizadas.
- Usuario: dispone de permisos limitados.

Las rutas restringidas también verifican los permisos desde el servidor. Intentar acceder directamente a una ruta administrativa sin autorización produce una respuesta HTTP 403.

## 4.3 Protección CSRF

El sistema utiliza tokens CSRF para proteger las operaciones que reciben información mediante formularios.

El token se genera utilizando mecanismos criptográficamente seguros y se verifica antes de procesar las solicitudes protegidas.

## 4.4 Protección de sesiones

El sistema utiliza sesiones PHP para mantener la identidad del usuario autenticado.

Entre las medidas implementadas se encuentran:

- Regeneración del identificador de sesión después de iniciar sesión.
- Destrucción de la sesión al cerrar sesión.
- Control del tiempo de inactividad.
- Configuración de protección para las cookies de sesión.

## 4.5 Política de seguridad de contenido

Se utiliza una política Content Security Policy (CSP) mediante encabezados HTTP para limitar los orígenes permitidos de determinados recursos.

## 4.6 Encabezados HTTP de seguridad

El sistema incorpora encabezados de seguridad para reducir riesgos relacionados con la carga de contenido y la interpretación de recursos del navegador.

## 4.7 Recursos locales

Bootstrap se carga desde archivos locales del proyecto:

- `assets/vendor/bootstrap/css/bootstrap.min.css`
- `assets/vendor/bootstrap/js/bootstrap.bundle.min.js`

Esto evita depender de servidores CDN externos para estos recursos.

## 4.8 Configuración de la base de datos

Los parámetros de conexión se centralizan en `config/database.php`.

Las credenciales de conexión no deben publicarse dentro de la documentación ni compartirse en repositorios públicos.

---


# 5. Pruebas automatizadas

EcoFerre utiliza PHPUnit para ejecutar pruebas automatizadas sobre diferentes componentes del sistema.

## 5.1 Configuración

La configuración de PHPUnit se encuentra en `phpunit.xml`.

Las pruebas están organizadas dentro de la carpeta `tests`.

## 5.2 Archivos de pruebas

- `AutenticacionTest.php`: verificación de credenciales y estados de cuenta.
- `AutorizacionTest.php`: reglas de autorización y permisos.
- `ClientesControllerTest.php`: validaciones del módulo de clientes.
- `ProductosControllerTest.php`: validaciones del módulo de productos.
- `UsuariosControllerTest.php`: validaciones del módulo de usuarios.

## 5.3 Ejecución

Desde la carpeta principal del proyecto:

`& "C:\php85\php.exe" ".\vendor\bin\phpunit" --configuration ".\phpunit.xml"`

## 5.4 Resultado de la última ejecución completa

- Pruebas ejecutadas: 44.
- Aserciones: 46.
- Pruebas aprobadas: 44.
- Pruebas fallidas: 0.
- Errores: 0.

**Resultado:** OK (44 tests, 46 assertions).

Las pruebas comprueban principalmente métodos de validación, reglas de autorización y verificación de credenciales. No representan una prueba integral de todas las operaciones HTTP, sesiones y procesos de la aplicación.

---
# 6. Instalación y configuración

## 6.1 Requisitos del sistema

Para instalar y ejecutar EcoFerre se necesita:

- Sistema operativo Windows 10 o superior.
- XAMPP con servidor Apache y MySQL o MariaDB.
- PHP compatible con la aplicación.
- Navegador web actualizado.
- Composer, necesario para instalar las herramientas de desarrollo y ejecutar las pruebas automatizadas.
- phpMyAdmin para administrar e importar la base de datos.

## 6.2 Preparación del proyecto

1. Obtener la carpeta del proyecto desde el repositorio privado de GitHub o desde la carpeta compartida en Google Drive.
2. Copiar el proyecto a una ubicación local de la computadora.
3. Iniciar Apache y MySQL desde el panel de control de XAMPP.
4. Configurar Apache para que pueda acceder a la carpeta del proyecto.

Si el proyecto se encuentra dentro de `htdocs`, se puede acceder utilizando la ruta local correspondiente.

Si se encuentra fuera de `htdocs`, será necesario configurar un alias en Apache mediante las directivas `Alias` y `Directory`, adaptando la ruta a la ubicación del proyecto.

## 6.3 Configuración de la base de datos

1. Abrir phpMyAdmin desde el navegador.
2. Crear una base de datos con el nombre `ecoferre_db`.
3. Seleccionar la base de datos recién creada.
4. Importar el archivo `Eco_Ferre_Backup.sql`.
5. Comprobar que se hayan creado correctamente las tablas y sus relaciones.

El respaldo contiene la información necesaria para iniciar el funcionamiento del sistema, incluida la cuenta administradora existente.

## 6.4 Configuración de la conexión

Revisar el archivo `config/database.php` y configurar los parámetros de conexión correspondientes al entorno local:

- Servidor de base de datos.
- Nombre de la base de datos.
- Usuario.
- Contraseña.

Las credenciales de conexión deben corresponder a la instalación local de MySQL o MariaDB y mantenerse privadas.

## 6.5 Instalación de dependencias

Para instalar las herramientas de desarrollo, abrir PowerShell desde la carpeta principal del proyecto y ejecutar:

`composer install`

Este procedimiento instala las dependencias definidas en `composer.json` y `composer.lock`, necesarias para las pruebas automatizadas y la generación de documentación.

## 6.6 Ejecución de la aplicación

1. Iniciar Apache y MySQL desde XAMPP.
2. Abrir un navegador web.
3. Ingresar a la dirección local configurada para EcoFerre.

Dirección de ejemplo:

`http://localhost/ecoferre/`

La dirección puede variar dependiendo de la configuración de Apache.

## 6.7 Acceso al sistema y credenciales

EcoFerre dispone de una cuenta con rol de administrador, incluida en la base de datos de entrega.

El nombre de usuario y la contraseña se proporcionarán al instructor mediante un archivo independiente, compartido de forma privada en Google Drive.

Estas credenciales permiten acceder a EcoFerre desde cualquiera de las copias del proyecto, siempre que se haya importado el mismo respaldo de la base de datos.

No es necesario ejecutar `crear_admin.php` para realizar la instalación.

## 6.8 Verificación de PHP y pruebas automatizadas

Consultar la versión de PHP instalada:

`php -v`

Verificar la sintaxis de un archivo PHP:

`php -l ruta\del\archivo.php`

Para ejecutar las pruebas automatizadas de PHPUnit:

`php .\vendor\bin\phpunit --configuration .\phpunit.xml`

La ejecución de las pruebas permite comprobar el funcionamiento de los componentes y las reglas de autorización del sistema.


## 6.9 Generación de documentación automática

EcoFerre utiliza phpDocumentor para generar la documentación técnica del código fuente.

Para documentar las clases, métodos, funciones y archivos PHP se utilizan comentarios estructurados de tipo DocBlock (`/** ... */`). Estos comentarios describen el propósito de cada elemento y, cuando corresponde, sus parámetros, valores de retorno y excepciones.

Para generar la documentación automática mediante phpDocumentor, ejecutar:

`php .\vendor\bin\phpdoc run -c .\phpdoc.dist.xml`

La herramienta analiza los archivos PHP configurados en `phpdoc.dist.xml` y genera la documentación en formato HTML.

La documentación generada se encuentra en:

`docs/api/index.html`

Para consultarla, abrir el archivo `index.html` en un navegador web.

En el entorno de desarrollo utilizado para el proyecto se empleó phpDocumentor 3.10.0 y PHP 8.5.13.


## 6.10 Documentación complementaria

La guía técnica se encuentra en:

`docs/GUIA_TECNICA_ECOFERRE.md`

La documentación automática de clases, métodos y archivos se encuentra en:

`docs/api/index.html`