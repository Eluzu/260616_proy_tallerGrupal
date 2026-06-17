# Proyecto Final: Sistema de Gestión de Inventario (CRUD MVC en PHP Puro)

¡Bienvenido! Este documento es la guía oficial y presentación de nuestro proyecto final para el taller grupal. Se trata de un **Sistema de Gestión de Inventario** desarrollado utilizando el **Patrón MVC (Modelo-Vista-Controlador)** nativo (sin frameworks) en PHP.

---

## 👥 Integrantes del Equipo de Desarrollo

**Instituto Técnico Superior Ibarra (ITSI) - Carrera de Desarrollo de Software en Línea**

*   **Samara Puga:** Investigación y Diseño (Aporte de ideas creativas, levantamiento de requerimientos y estructura del flujo de usuario).
*   **Marcia Guerrero:** Investigación y QA (Investigación de soluciones viables, pruebas de calidad y validación de la lógica de negocio).
*   **Jose Daniel Luzuriaga:** Desarrollador Principal (Encargado de la escritura del código, arquitectura del sistema MVC y maquetación final).

---

## 🚀 ¿Qué construimos en este proyecto?

Hemos evolucionado un CRUD básico hacia un módulo de inventario completo (`db_prodisec`), implementando las siguientes mejoras destacadas:

1.  **Gestión Completa de Productos:** Un CRUD que no solo guarda en una tabla, sino que se relaciona con catálogos dinámicos de `marcas` y `categorias` usando sentencias `INNER JOIN` para mostrar información legible.
2.  **Portada y Navegación Constante:** Se implementó un controlador especializado (`HomeController`) para gestionar una portada o página de bienvenida profesional. Además, se modularizó el diseño creando un archivo `navbar.php` (Layout) para evitar repetir código HTML en cada vista.
3.  **Seguridad y Sesiones:** Implementamos validaciones y subida segura de imágenes, previniendo borrados accidentales de la imagen por defecto (`default.png`), y utilizamos variables de sesión (`$_SESSION`) para transmitir mensajes de estado entre el backend y el frontend de forma temporal.

---

## 🏗️ Arquitectura del Proyecto

El proyecto respeta la separación de responsabilidades:

*   **Modelos (`Producto.php`):** Gestiona la lógica de datos y consultas SQL mediante PDO.
*   **Vistas (`views/`):** Interfaces de usuario en HTML/PHP y Bootstrap, encargadas únicamente de la presentación.
*   **Controladores (`ProductoController.php`, `HomeController.php`):** Intermediarios que procesan las peticiones GET/POST, invocan a los modelos correspondientes y renderizan las vistas.
*   **Front Controller (`index.php`):** Un único punto de entrada que enruta todo el tráfico de la aplicación y arranca la sesión.

---

## 💻 Stack Tecnológico

*   **Backend:** PHP (Orientado a Objetos).
*   **Base de Datos:** MySQL / MariaDB (con acceso seguro vía PDO y sentencias preparadas).
*   **Frontend:** HTML5 y Bootstrap 5.3.8 (CDN).
*   **Interactividad:** Vanilla JavaScript y SweetAlert2.

---

## 🌟 Componente de Investigación Autónoma: SweetAlert2

Cumpliendo con los requerimientos técnicos del proyecto y bajo la restricción de **no usar los nativos `alert()` y `confirm()` de JavaScript**, el equipo investigó y documentó la integración de la librería **SweetAlert2**.

Se logró implementar satisfactoriamente en los siguientes escenarios críticos:

1.  **Confirmación de Eliminación:** Al presionar "Eliminar" en la tabla, se invoca una función JavaScript que levanta un modal estilizado de SweetAlert2 advirtiendo al usuario. La redirección al script de borrado (`index.php?action=delete`) ocurre estrictamente si el usuario clica en el botón "Sí, eliminar".
2.  **Toasts (Alertas Flotantes) de Éxito:** Se configuró un sistema en el que los controladores PHP asignan mensajes en `$_SESSION['mensaje']` antes de redirigir. La vista `lista.php` lee esta sesión e inyecta dinámicamente un Toast de SweetAlert2 en la esquina superior derecha informando si el registro fue creado, editado o eliminado con éxito, desapareciendo automáticamente tras 3 segundos y limpiando la sesión.

---

## 📂 Estructura de Directorios (Actualizada)

```text
proy_tallerGrupal/
├── config/
│   └── database.php              # Credenciales y conexión a db_prodisec usando PDO.
├── controllers/
│   ├── HomeController.php        # Controlador para la portada (página principal).
│   └── ProductoController.php    # Lógica del CRUD de productos.
├── DB/
│   └── db_prodisec.sql           # Script SQL para estructurar la base de datos e insertar registros.
├── models/
│   └── Producto.php              # Consultas a la tabla productos, con INNER JOIN a categorías y marcas.
├── views/
│   ├── home/
│   │   └── index.php             # Vista de la portada con datos del equipo.
│   ├── layouts/
│   │   └── navbar.php            # Menú de navegación reutilizable.
│   └── productos/
│       ├── create.php            # Formulario para registrar un nuevo producto.
│       ├── edit.php              # Formulario para actualizar datos.
│       ├── lista.php             # Inventario general (Tabla de datos y lógica SweetAlert).
│       └── show.php              # Vista detallada de un producto específico.
├── uploads/                      # Almacenamiento de imágenes de los productos.
└── index.php                     # Enrutador principal y arranque de sesiones.
```

---

## 🔄 Flujo de Trabajo (¿Cómo funciona por dentro?)

Para entender el proyecto, analicemos qué pasa cuando un usuario quiere ver la lista de empleados:

1.  **Petición:** El usuario entra a `index.php` (o `index.php?action=index`).
2.  **Front Controller (`index.php`):** Captura el valor `action` de la URL mediante `$_GET['action']`. Si no existe, asume `index`. Evalúa un `switch` y llama al método `$controller->index()`.
3.  **El Controlador (`EmpleadoController.php`):**
    *   Su método `index()` llama al Modelo: `$empleados = $this->modelo->listar();`
    *   Luego incluye la vista: `include 'views/empleados/lista.php';`
4.  **El Modelo (`Empleado.php`):** El método `listar()` prepara la consulta `SELECT * FROM emple`, la ejecuta en la base de datos MySQL y devuelve el resultado.
5.  **La Vista (`lista.php`):** Toma la variable `$empleados` inyectada por el controlador, hace un bucle `while` e imprime dinámicamente el HTML con las clases de Bootstrap.

---

## 🚀 Configuración y Puesta en Marcha

Si eres un desarrollador clonando este proyecto por primera vez, sigue estos pasos:

1.  **Base de datos:**
    *   Abre tu gestor de base de datos (phpMyAdmin, DBeaver, MySQL Workbench, etc.).
    *   Importa el archivo `DB/backup_db_empresa.sql`. Esto creará la base de datos `db_empresa4`, la tabla `emple` e insertará datos de prueba.
2.  **Carpetas necesarias:**
    *   Asegúrate de que exista una carpeta llamada `uploads/` en la raíz del proyecto. Si no existe, créala y asegúrate de que tenga permisos de escritura, ya que ahí se guardarán las fotos de los empleados subidas desde el formulario.
3.  **Ejecución:**
    *   Coloca el proyecto en la carpeta pública de tu servidor local (como `htdocs` en XAMPP o `www` en WAMP/Laragon).
    *   Ingresa desde tu navegador a `http://localhost/tu_ruta/260611_proyMVC_crud2/`.

---

## 🛡️ Detalles Técnicos Interesantes a Estudiar

*   **Subida de Archivos:** Observa el método `store` y `update` en `EmpleadoController.php`. Aprenderás cómo PHP procesa archivos mediante `$_FILES`, les asigna un nombre único con `time()` y los mueve con `move_uploaded_file()`.
*   **Checkbox Booleano:** Nota cómo se maneja el estado "Activo" (`isset($_POST['activo']) ? 1 : 0`). Es un excelente ejemplo de cómo convertir datos de un formulario web a tipos numéricos para la base de datos.
*   **Eliminación Segura de Archivos:** Cuando se borra un empleado (`delete`), el sistema usa `unlink()` para borrar físicamente la imagen del servidor, ahorrando espacio.

---
> *¡Disfruta aprendiendo código limpio y estructurado!*