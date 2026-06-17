# 📖 Bitácora de Prompts - Proyecto Final

Este documento detalla los 3 prompts más importantes y estratégicos que el equipo utilizó para interactuar con la IA, resolver problemas complejos y desarrollar las características clave de este Sistema de Inventario.

---

### 🛠️ Prompt 1: Refactorización y Adaptación a la Nueva Base de Datos
**El Problema:** Teníamos un proyecto base que realizaba un CRUD de una tabla simple ("empleados"). El reto era pivotar todo el sistema para trabajar con un inventario de "productos" que requería relacionar llaves foráneas con catálogos dinámicos ("marcas" y "categorías") sin perder el patrón MVC.

**El Prompt Utilizado:**
> *"Analiza el proyecto MVC de empleados y el script SQL `db_prodisec.sql` que contiene un sistema de inventario. Necesito que refactorices el proyecto para gestionar Productos. Crea el Modelo, Controlador y Vistas haciendo las respectivas adaptaciones. Usa sentencias INNER JOIN en el modelo para traer los nombres de las marcas y categorías en lugar de sus IDs, y haz que los formularios se alimenten de estas tablas dinámicamente."*

**Resultado y Adaptación:** La IA nos proporcionó la estructura de los nuevos archivos (`Producto.php`, `ProductoController.php`). Nosotros lo adaptamos limpiando los archivos residuales del sistema viejo e integrando las consultas preparadas (`PDO`) para garantizar la seguridad frente a inyecciones SQL.

---

### 🎨 Prompt 2: Creación de la Portada e Integración del Layout
**El Problema:** Necesitábamos una página de presentación (Home) con la información del equipo de trabajo, pero al tener un *Front Controller* (`index.php`) que controlaba todo el tráfico del CRUD, era complejo añadir una página estática sin duplicar código HTML o dañar las rutas.

**El Prompt Utilizado:**
> *"Crea una Portada de Inicio (Index) que actúe como bienvenida. Presenta de forma creativa con Bootstrap los perfiles de: Samara Puga (Investigación y Diseño), Marcia Guerrero (Investigación y QA) y Jose Daniel Luzuriaga (Desarrollador Principal) del ITSI. Además, extrae el menú de navegación a un archivo reutilizable (navbar.php) y ajusta el Front Controller para que permita alternar limpiamente entre la Portada y el Módulo CRUD."*

**Resultado y Adaptación:** Este prompt nos resolvió un problema arquitectónico importante. Nos enseñó a crear un `HomeController` y a dividir la vista en componentes ("layouts"). Lo adaptamos inyectando el código de la navbar con `include` en cada página del CRUD, logrando una navegación perfecta.

---

### 🚀 Prompt 3: Implementación Autónoma de SweetAlert2 con PHP Sessions
**El Problema:** El requerimiento exigía el uso de *SweetAlert2* y prohibía los `alert()` nativos. Mostrar un modal antes de borrar con JS era relativamente sencillo, pero mostrar una alerta flotante (Toast) *después* de guardar o editar un registro era un desafío, porque al recargar la página vía PHP (`header("Location:...")`), el JavaScript se reiniciaba y perdía el mensaje.

**El Prompt Utilizado:**
> *"Necesito implementar SweetAlert2 en mi CRUD. Primero, ¿cómo reemplazo el confirm() nativo al eliminar un producto en la tabla? Y segundo, el reto principal: ¿cómo muestro una alerta flotante (Toast) de éxito en la vista DESPUÉS de que el controlador PHP haya guardado o editado un registro y recargado la página hacia index.php?"*

**Resultado y Adaptación:** El asistente nos explicó el concepto de puente Backend-Frontend utilizando Variables de Sesión en PHP (`session_start()`). Adaptamos la solución creando una variable `$_SESSION['mensaje']` en el controlador justo antes de hacer la redirección, y en la vista `lista.php` agregamos una condición PHP que detecta esa variable, dispara la alerta Toast de SweetAlert2 e inmediatamente limpia la sesión para que el mensaje no se repita.

---

**Conclusión:** 
El uso de Prompts estructurados, indicando claramente el contexto, el problema técnico y las restricciones, nos permitió utilizar la IA como un mentor arquitectónico, acelerando nuestro desarrollo y permitiéndonos comprender conceptos avanzados de la comunicación entre PHP y JavaScript.