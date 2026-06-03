# Prompt e Instrucciones de Implementación: Backend de Catálogos e Inventario (ElectroShop POS)

> [!IMPORTANT]
> **REGLA DE TRABAJO Y COMMITS:** 
> Implementar estas secciones **una por una (secuencialmente)**. Se realizará **un commit de Git por cada sección completada** de forma individual. 
> **No avances a la siguiente sección hasta que la anterior esté completamente terminada, probada y lista para commit.** El flujo debe ser:
> `Implementar Sección` ➔ `Verificar y Probar` ➔ `Hacer Commit` ➔ `Pasar a la siguiente Sección`.

---

## CONTEXTO DE ARQUITECTURA DEL PROYECTO

El sistema está construido en **PHP 8.0+** y **MySQL** siguiendo el patrón **MVC modular** centralizado en un *Front Controller* (`index.php`) y enrutado mediante parámetros en la URL (`index.php?mod=modulo&op=operacion`).

### Reglas Críticas de Codificación Backend:
1.  **Cero Consultas SQL en PHP:** Queda terminantemente prohibido escribir sentencias `SELECT`, `INSERT`, `UPDATE` o `DELETE` directamente en el código de PHP. Toda interacción con la base de datos debe realizarse llamando a Procedimientos Almacenados.
2.  **Uso de la Capa DB (`model/DB.php`):**
    *   Para obtener un conjunto de registros (filas): `DB::call('sp_nombre_procedimiento', [$param1, $param2])`
    *   Para obtener un único registro (o fila única): `DB::callOne('sp_nombre_procedimiento', [$param1, $param2])`
3.  **Seguridad y Sesión Obligatoria:**
    *   Todo controlador debe verificar privilegios al inicio mediante:
        `if (!Session::puede('clave_modulo', 'accion')) { ... }`
        (Las acciones son: `'leer'`, `'crear'`, `'editar'`, `'eliminar'`).
    *   Toda petición modificadora (POST) debe validar el token de seguridad CSRF ejecutando la función global `verificarCsrfPost();` del archivo `control/helpers.php` al inicio de su procesamiento.
4.  **Respuestas JSON del Controlador:**
    *   Para peticiones AJAX de escritura, utilizar las funciones auxiliares de `control/helpers.php`:
        *   `jsonOk('Mensaje de éxito', $datosExtra);`
        *   `jsonFail('Mensaje de error descriptivo', $codigoHTTP);` (Ej. 400 o 403).
5.  **Carga del Layout GET (`op=ver`):**
    *   Para peticiones GET (`op=ver`), el controlador debe preparar las variables lógicas requeridas, definir `$paginaTitulo` y `$paginaIcono`, y cargar la estructura layout tradicional:
        ```php
        $paginaTitulo = 'Nombre Módulo';
        $paginaIcono  = 'fa-icono-correspondiente';
        require ROOT . '/view/layout/header.php';
        // Impresión provisoria para validar los datos del backend en esta etapa
        echo '<div id="backend-validate" class="card" style="margin:20px; padding:20px;" data-json="' . htmlspecialchars(json_encode($datosObtenidos)) . '">';
        echo '<h3>Módulo: ' . $paginaTitulo . ' (Backend Operativo)</h3>';
        echo '<p>Datos inyectados exitosamente en la capa lógica.</p></div>';
        require ROOT . '/view/layout/footer.php';
        ```

---

## GUÍA DE IMPLEMENTACIÓN PASO A PASO (1 SECCIÓN = 1 COMMIT)

---

### SECCIÓN 1: Categorías (`categories`) ➔ [COMMIT 1]

Manejo del catálogo de categorías de productos.

#### 1. Procedimientos Almacenados en `DB/DML.sql`:
*   `sp_categoria_Listar()`: Obtener todas las categorías ordenadas por nombre.
*   `sp_categoria_ObtenerPorId(IN p_Id INT)`: Obtener detalles de una categoría específica.
*   `sp_categoria_Guardar(IN p_Id INT, IN p_Nombre VARCHAR(100), IN p_Descripcion VARCHAR(255), IN p_Icono VARCHAR(50), IN p_Color VARCHAR(7), IN p_ColorFondo VARCHAR(9))`:
    *   Si `p_Id = 0` o `NULL`: Realiza un `INSERT`.
    *   Si `p_Id > 0`: Realiza un `UPDATE`.
*   `sp_categoria_Eliminar(IN p_Id INT)`: Eliminar el registro físicamente de la tabla `Categoria`.

#### 2. Lógica de Negocio (Crear `model/services/CategoriaService.php`):
*   `CategoriaService::listar()`
*   `CategoriaService::obtenerPorId($id)`
*   `CategoriaService::guardar($datos)`
*   `CategoriaService::eliminar($id)`: **Regla de Validación:** Antes de invocar al procedimiento de eliminación, verificar si existen productos activos asociados a esta categoría (se puede crear una consulta rápida o validar dentro del SP). Si existen productos, lanzar una excepción de negocio con el mensaje: *"No se puede eliminar la categoría porque tiene productos asociados"*.

#### 3. Controlador (Modificar `control/CategoriesController.php`):
Reemplazar el stub actual para responder a:
*   `ver` (GET): Obtiene la lista de categorías y carga el layout base.
*   `guardar` (POST): Valida CSRF, verifica permisos de `'crear'` o `'editar'`, invoca a `CategoriaService::guardar()` y retorna `jsonOk()`.
*   `eliminar` (POST): Valida CSRF, verifica permisos de `'eliminar'`, invoca a `CategoriaService::eliminar()` y retorna `jsonOk()`.

---

### SECCIÓN 2: Proveedores (`suppliers`) ➔ [COMMIT 2]

Catálogo de abastecedores comerciales y su relación con las categorías.

#### 1. Procedimientos Almacenados en `DB/DML.sql`:
*   `sp_proveedor_Listar()`: Obtener todos los proveedores.
*   `sp_proveedor_ObtenerPorId(IN p_Id INT)`: Obtener detalles de un proveedor.
*   `sp_proveedor_Guardar(IN p_Id INT, IN p_Nombre VARCHAR(150), IN p_Contacto VARCHAR(100), IN p_Ruc VARCHAR(20), IN p_Email VARCHAR(150), IN p_Telefono VARCHAR(30), IN p_Direccion VARCHAR(255), IN p_CondicionPago VARCHAR(20), IN p_Estado VARCHAR(20))`:
    *   Inserta o edita según corresponda. Retorna el ID del proveedor.
*   `sp_proveedor_Eliminar(IN p_Id INT)`: Eliminar registro.
*   `sp_proveedor_SincronizarCategorias(IN p_IdProveedor INT, IN p_CategoriasJson JSON)`:
    *   Procedimiento de apoyo para limpiar y reinsertar las categorías que provee el abastecedor en la tabla asociativa `ProveedorCategoria`.

#### 2. Lógica de Negocio (Crear `model/services/ProveedorService.php`):
*   `ProveedorService::listar()`
*   `ProveedorService::obtenerPorId($id)`
*   `ProveedorService::guardar($datos)`: Debe recibir además un array con los IDs de categorías asociadas. Envolviendo todo en el servicio, llama a `sp_proveedor_Guardar` y luego a `sp_proveedor_SincronizarCategorias` para guardar la relación de categorías asignadas.
*   `ProveedorService::eliminar($id)`: Valida relaciones antes de borrar.

#### 3. Controlador (Modificar `control/SuppliersController.php`):
Reemplazar el stub actual para responder a:
*   `ver` (GET): Carga layout base y lista proveedores con sus categorías asociadas.
*   `guardar` (POST): Valida CSRF y permisos, invoca a `ProveedorService::guardar()` y retorna `jsonOk()`.
*   `eliminar` (POST): Valida CSRF, invoca a `ProveedorService::eliminar()` y retorna `jsonOk()`.

---

### SECCIÓN 3: Productos (`products`) ➔ [COMMIT 3]

Gestión de la ficha de productos.

#### 1. Procedimientos Almacenados en `DB/DML.sql`:
*   `sp_producto_Listar()`: Retorna todos los productos detallando el nombre de su categoría y el nombre de su proveedor.
*   `sp_producto_ObtenerPorId(IN p_Id INT)`: Detalla la ficha de un producto.
*   `sp_producto_Guardar(IN p_Id INT, IN p_Codigo VARCHAR(20), IN p_Nombre VARCHAR(200), IN p_IdCategoria INT, IN p_PrecioCompra DECIMAL(10,2), IN p_PrecioVenta DECIMAL(10,2), IN p_StockMinimo INT, IN p_Unidad VARCHAR(10), IN p_Estado VARCHAR(20), IN p_IdProveedor INT, IN p_Imagen LONGTEXT)`:
    *   Inserta o actualiza el registro en `Producto`. (Nota: Al crear, se inicializan `Stock = 0` y `UnidadesVendidas = 0`).
*   `sp_producto_Eliminar(IN p_Id INT)`: Elimina el registro físico o realiza eliminación lógica (cambio de estado a `'inactivo'`).
*   `sp_producto_VerificarCodigoUnico(IN p_Id INT, IN p_Codigo VARCHAR(20))`: Auxiliar para validar unicidad.

#### 2. Lógica de Negocio (Crear `model/services/ProductoService.php`):
*   `ProductoService::listar()`
*   `ProductoService::obtenerPorId($id)`
*   `ProductoService::guardar($datos)`:
    *   **Regla de Validación:** Verificar mediante el stored procedure que el `Codigo` no esté registrado para otro producto. Si está duplicado, lanzar excepción: *"El código de producto ya se encuentra registrado"*.
*   `ProductoService::eliminar($id)`

#### 3. Controlador (Modificar `control/ProductsController.php`):
Reemplazar el stub actual para responder a:
*   `ver` (GET): Obtiene datos de productos y carga el layout base.
*   `guardar` (POST): Valida CSRF y permisos, llama a `ProductoService::guardar()` y retorna `jsonOk()`.
*   `eliminar` (POST): Valida CSRF y permisos, llama a `ProductoService::eliminar()` y retorna `jsonOk()`.

---

### SECCIÓN 4: Movimientos de Inventario (`inventory`) ➔ [COMMIT 4]

Control del stock físico e historial de movimientos no vinculados a ventas.

#### 1. Procedimientos Almacenados en `DB/DML.sql`:
*   `sp_inventario_ListarMovimientos(IN p_IdProducto INT, IN p_Tipo VARCHAR(20))`: Retorna los movimientos de `MovimientoInventario` con filtros opcionales.
*   **`sp_inventario_RegistrarAjuste` (Procedimiento Transaccional):**
    Debe usar `START TRANSACTION` y `DECLARE EXIT HANDLER FOR SQLEXCEPTION` para asegurar atomicidad.
    **Parámetros:** `IN p_IdProducto INT, IN p_Cantidad INT, IN p_Tipo VARCHAR(10), IN p_Motivo VARCHAR(255), IN p_IdTrabajador INT`
    **Lógica interna:**
    1.  Insertar el registro en la tabla `MovimientoInventario` con `Fecha = NOW()`.
    2.  Si `p_Tipo = 'entrada'`: Sumar la cantidad al stock del producto.
    3.  Si `p_Tipo = 'salida'`: Restar la cantidad al stock del producto.
        *   **Validación Crítica:** Si el stock del producto cae por debajo de 0, forzar un `ROLLBACK` y lanzar un error de stock insuficiente.
    4.  Hacer `COMMIT`.

#### 2. Lógica de Negocio (Crear `model/services/InventarioService.php`):
*   `InventarioService::listarMovimientos($idProducto = null, $tipo = null)`
*   `InventarioService::registrarAjuste($idProducto, $cantidad, $tipo, $motivo, $idTrabajador)`: Valida que la cantidad sea mayor a 0 y llama al procedimiento transaccional.

#### 3. Controlador (Modificar `control/InventoryController.php`):
Reemplazar el stub actual para responder a:
*   `ver` (GET): Inyecta listado de existencias, productos bajo stock mínimo y movimientos recientes. Carga el layout base.
*   `registrar-ajuste` (POST): Valida CSRF, verifica permisos de `'editar'` o `'crear'`, invoca a `InventarioService::registrarAjuste()` usando el ID del trabajador logueado (`Session::getId()`), y retorna `jsonOk('Ajuste de inventario aplicado')`.

---

### SECCIÓN 5: Trabajadores (`workers`) ➔ [COMMIT 5]

Gestión de la cuenta y ficha de los operadores del sistema.

#### 1. Procedimientos Almacenados en `DB/DML.sql`:
*   `sp_trabajador_Listar()`: Obtiene todos los trabajadores mostrando el nombre de su rol de seguridad.
*   `sp_trabajador_ObtenerPorId(IN p_Id INT)`: Detalla la ficha del trabajador.
*   `sp_trabajador_Guardar(IN p_Id INT, IN p_Nombre VARCHAR(100), IN p_IdRol INT, IN p_Email VARCHAR(150), IN p_Password VARCHAR(255), IN p_Telefono VARCHAR(30), IN p_Direccion VARCHAR(255), IN p_Estado VARCHAR(20), IN p_Salario DECIMAL(10,2), IN p_Avatar VARCHAR(5), IN p_ColorAvatar VARCHAR(7))`:
    *   Si es inserción, guarda el registro.
    *   Si es edición y `p_Password` viene como `NULL` o cadena vacía `''`, conserva la contraseña actual del trabajador en la base de datos sin alterarla.
*   `sp_trabajador_Eliminar(IN p_Id INT)`: Elimina el registro físico o lo marca como inactivo.

#### 2. Lógica de Negocio (Crear `model/services/TrabajadorService.php`):
*   `TrabajadorService::listar()`
*   `TrabajadorService::obtenerPorId($id)`
*   `TrabajadorService::guardar($datos)`:
    *   **Regla de Encriptación:** Si en `$datos['password']` viene un texto plano, se debe encriptar de forma obligatoria en la capa de PHP mediante `password_hash($datos['password'], PASSWORD_DEFAULT)` antes de invocar al stored procedure de guardado.
*   `TrabajadorService::eliminar($id)`: **Regla de Validación:** Impedir que se intente eliminar a la cuenta del Administrador principal del sistema (con `Id = 1` o `IdRol = 1`), arrojando excepción de error controlado.

#### 3. Controlador (Modificar `control/WorkersController.php`):
Reemplazar el stub actual para responder a:
*   `ver` (GET): Lista los trabajadores activos/inactivos para el layout base.
*   `guardar` (POST): Valida CSRF y permisos de seguridad, llama a `TrabajadorService::guardar()` y retorna `jsonOk()`.
*   `eliminar` (POST): Valida CSRF y permisos, llama a `TrabajadorService::eliminar()` y retorna `jsonOk()`.
