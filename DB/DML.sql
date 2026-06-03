
USE electroshop_db;

DELIMITER $$

-- ── Autenticación ──────────────────────────────────────────────────────────

DROP PROCEDURE IF EXISTS sp_auth_ObtenerDatosDeAcceso $$
CREATE PROCEDURE sp_auth_ObtenerDatosDeAcceso(IN p_Email VARCHAR(150))
BEGIN
    SELECT
        t.Id,
        t.Nombre,
        t.`Password`,
        t.Estado,
        t.Avatar,
        t.ColorAvatar,
        r.Id     AS IdRol,
        r.Nombre AS NombreRol
    FROM Trabajador t
    INNER JOIN Rol r ON r.Id = t.IdRol
    WHERE t.Email = p_Email
    LIMIT 1;
END $$

DROP PROCEDURE IF EXISTS sp_auth_ObtenerPermisosPorRol $$
CREATE PROCEDURE sp_auth_ObtenerPermisosPorRol(IN p_IdRol INT)
BEGIN
    SELECT
        m.Clave,
        rp.Leer,
        rp.Crear,
        rp.Editar,
        rp.Eliminar
    FROM RolPermiso rp
    INNER JOIN Modulo m ON m.Id = rp.IdModulo
    WHERE rp.IdRol = p_IdRol
    ORDER BY m.Orden;
END $$

DELIMITER ;


-- ── Configuración ──────────────────────────────────────────────────────────

DELIMITER $$

DROP PROCEDURE IF EXISTS sp_config_Obtener $$
CREATE PROCEDURE sp_config_Obtener()
BEGIN
    SELECT * FROM Configuracion WHERE Id = 1 LIMIT 1;
END $$

DROP PROCEDURE IF EXISTS sp_config_ActualizarNegocio $$
CREATE PROCEDURE sp_config_ActualizarNegocio(
    IN p_Nombre             VARCHAR(100),
    IN p_RazonSocial        VARCHAR(150),
    IN p_Ruc                VARCHAR(20),
    IN p_Direccion          VARCHAR(255),
    IN p_Ciudad             VARCHAR(100),
    IN p_Pais               VARCHAR(100),
    IN p_Telefono           VARCHAR(30),
    IN p_Celular            VARCHAR(30),
    IN p_Email              VARCHAR(150),
    IN p_SitioWeb           VARCHAR(255),
    IN p_RegimenTributario  VARCHAR(100)
)
BEGIN
    UPDATE Configuracion
    SET Nombre            = p_Nombre,
        RazonSocial       = p_RazonSocial,
        Ruc               = p_Ruc,
        Direccion         = p_Direccion,
        Ciudad            = p_Ciudad,
        Pais              = p_Pais,
        Telefono          = p_Telefono,
        Celular           = p_Celular,
        Email             = p_Email,
        SitioWeb          = p_SitioWeb,
        RegimenTributario = p_RegimenTributario
    WHERE Id = 1;
END $$

DROP PROCEDURE IF EXISTS sp_config_ActualizarLogo $$
CREATE PROCEDURE sp_config_ActualizarLogo(IN p_Logo VARCHAR(255))
BEGIN
    UPDATE Configuracion SET LogoImagen = p_Logo WHERE Id = 1;
END $$

DROP PROCEDURE IF EXISTS sp_config_ActualizarDivisa $$
CREATE PROCEDURE sp_config_ActualizarDivisa(
    IN p_TipoCambio          DECIMAL(10,4),
    IN p_MonedaVisualizacion VARCHAR(10),
    IN p_SimboloMoneda       VARCHAR(10),
    IN p_IdTrabajador        INT
)
BEGIN
    DECLARE v_TcActual DECIMAL(10,4);
    SELECT TipoCambio INTO v_TcActual FROM Configuracion WHERE Id = 1;

    UPDATE Configuracion
    SET TipoCambio          = p_TipoCambio,
        MonedaVisualizacion = p_MonedaVisualizacion,
        SimboloMoneda       = p_SimboloMoneda
    WHERE Id = 1;

    IF p_TipoCambio <> v_TcActual THEN
        INSERT INTO HistorialTipoCambio (TipoCambioAnterior, TipoCambioNuevo, IdTrabajador)
        VALUES (v_TcActual, p_TipoCambio, p_IdTrabajador);
    END IF;
END $$

DROP PROCEDURE IF EXISTS sp_config_ActualizarFacturacion $$
CREATE PROCEDURE sp_config_ActualizarFacturacion(
    IN p_Iva              DECIMAL(5,2),
    IN p_PrefijoFactura   VARCHAR(20),
    IN p_Secuencial       INT UNSIGNED
)
BEGIN
    UPDATE Configuracion
    SET Iva               = p_Iva,
        PrefijoFactura    = p_PrefijoFactura,
        SecuencialFactura = p_Secuencial
    WHERE Id = 1;
END $$

DROP PROCEDURE IF EXISTS sp_config_ActualizarMensajes $$
CREATE PROCEDURE sp_config_ActualizarMensajes(
    IN p_MensajeRecibo    TEXT,
    IN p_PieFactura       TEXT,
    IN p_MensajeWhatsapp  TEXT,
    IN p_CodigoPais       VARCHAR(10)
)
BEGIN
    UPDATE Configuracion
    SET MensajeRecibo      = p_MensajeRecibo,
        PieFactura         = p_PieFactura,
        MensajeWhatsapp    = p_MensajeWhatsapp,
        CodigoPaisWhatsapp = p_CodigoPais
    WHERE Id = 1;
END $$

DROP PROCEDURE IF EXISTS sp_config_ActualizarPlantillaRecibo $$
CREATE PROCEDURE sp_config_ActualizarPlantillaRecibo(
    IN p_Plantilla ENUM('T1','T2','T3','T4','T5','T6')
)
BEGIN
    UPDATE Configuracion SET PlantillaRecibo = p_Plantilla WHERE Id = 1;
END $$

DROP PROCEDURE IF EXISTS sp_config_ActualizarPlantillaCotizacion $$
CREATE PROCEDURE sp_config_ActualizarPlantillaCotizacion(
    IN p_Plantilla ENUM('T1','T2','T3','T4','T5','T6')
)
BEGIN
    UPDATE Configuracion SET PlantillaCotizacion = p_Plantilla WHERE Id = 1;
END $$


-- ── Métodos de Pago ────────────────────────────────────────────────────────

DROP PROCEDURE IF EXISTS sp_metodopago_Listar $$
CREATE PROCEDURE sp_metodopago_Listar()
BEGIN
    SELECT Id, Clave, Nombre, Icono, Activo,
           Banco, NombreCuenta, NumeroCuenta, Titular, ImagenQR
    FROM MetodoPago
    ORDER BY Id;
END $$

DROP PROCEDURE IF EXISTS sp_metodopago_ToggleActivo $$
CREATE PROCEDURE sp_metodopago_ToggleActivo(IN p_Id INT, IN p_Activo TINYINT)
BEGIN
    UPDATE MetodoPago SET Activo = p_Activo WHERE Id = p_Id;
END $$

DROP PROCEDURE IF EXISTS sp_metodopago_ActualizarDetalles $$
CREATE PROCEDURE sp_metodopago_ActualizarDetalles(
    IN p_Id           INT,
    IN p_Nombre       VARCHAR(80),
    IN p_Banco        VARCHAR(100),
    IN p_NombreCuenta VARCHAR(100),
    IN p_NumeroCuenta VARCHAR(50),
    IN p_Titular      VARCHAR(100),
    IN p_ImagenQR     LONGTEXT       -- NULL=mantener actual  ''=eliminar  base64=actualizar
)
BEGIN
    UPDATE MetodoPago
    SET Nombre       = p_Nombre,
        Banco        = p_Banco,
        NombreCuenta = p_NombreCuenta,
        NumeroCuenta = p_NumeroCuenta,
        Titular      = p_Titular,
        ImagenQR     = CASE
                           WHEN p_ImagenQR IS NULL THEN ImagenQR
                           WHEN p_ImagenQR = ''    THEN NULL
                           ELSE p_ImagenQR
                       END
    WHERE Id = p_Id;
END $$

DELIMITER ;


-- ── Roles y Permisos ───────────────────────────────────────────────────────

DELIMITER $$

DROP PROCEDURE IF EXISTS sp_roles_Listar $$
CREATE PROCEDURE sp_roles_Listar()
BEGIN
    SELECT
        r.Id,
        r.Nombre,
        r.Descripcion,
        r.Color,
        r.EsSistema,
        (SELECT COUNT(*) FROM Trabajador t WHERE t.IdRol = r.Id)
            AS CantTrabajadores,
        (SELECT COALESCE(SUM(rp.Leer + rp.Crear + rp.Editar + rp.Eliminar), 0)
         FROM RolPermiso rp WHERE rp.IdRol = r.Id)
            AS TotalPermisos
    FROM Rol r
    ORDER BY r.Id;
END $$

DROP PROCEDURE IF EXISTS sp_roles_ObtenerPorId $$
CREATE PROCEDURE sp_roles_ObtenerPorId(IN p_Id INT)
BEGIN
    SELECT Id, Nombre, Descripcion, Color, EsSistema FROM Rol WHERE Id = p_Id LIMIT 1;
END $$

DROP PROCEDURE IF EXISTS sp_roles_ListarModulos $$
CREATE PROCEDURE sp_roles_ListarModulos()
BEGIN
    SELECT Id, Clave, Nombre FROM Modulo ORDER BY Orden;
END $$

DROP PROCEDURE IF EXISTS sp_roles_ListarTrabajadoresActivos $$
CREATE PROCEDURE sp_roles_ListarTrabajadoresActivos()
BEGIN
    SELECT Id, Nombre, Avatar, ColorAvatar, Estado, IdRol
    FROM Trabajador
    WHERE Estado = 'activo'
    ORDER BY IdRol, Nombre;
END $$

DROP PROCEDURE IF EXISTS sp_roles_Crear $$
CREATE PROCEDURE sp_roles_Crear(
    IN p_Nombre      VARCHAR(50),
    IN p_Descripcion VARCHAR(255),
    IN p_Color       VARCHAR(7)
)
BEGIN
    INSERT INTO Rol (Nombre, Descripcion, Color, EsSistema)
    VALUES (p_Nombre, p_Descripcion, p_Color, FALSE);
    SELECT LAST_INSERT_ID() AS NuevoId;
END $$

DROP PROCEDURE IF EXISTS sp_roles_Actualizar $$
CREATE PROCEDURE sp_roles_Actualizar(
    IN p_Id          INT,
    IN p_Nombre      VARCHAR(50),
    IN p_Descripcion VARCHAR(255),
    IN p_Color       VARCHAR(7)
)
BEGIN
    UPDATE Rol
    SET Nombre      = p_Nombre,
        Descripcion = p_Descripcion,
        Color       = p_Color
    WHERE Id = p_Id;
END $$

DROP PROCEDURE IF EXISTS sp_roles_GuardarPermiso $$
CREATE PROCEDURE sp_roles_GuardarPermiso(
    IN p_IdRol    INT,
    IN p_IdModulo INT,
    IN p_Leer     TINYINT,
    IN p_Crear    TINYINT,
    IN p_Editar   TINYINT,
    IN p_Eliminar TINYINT
)
BEGIN
    INSERT INTO RolPermiso (IdRol, IdModulo, Leer, Crear, Editar, Eliminar)
    VALUES (p_IdRol, p_IdModulo, p_Leer, p_Crear, p_Editar, p_Eliminar)
    ON DUPLICATE KEY UPDATE
        Leer     = p_Leer,
        Crear    = p_Crear,
        Editar   = p_Editar,
        Eliminar = p_Eliminar;
END $$

DROP PROCEDURE IF EXISTS sp_roles_Eliminar $$
CREATE PROCEDURE sp_roles_Eliminar(IN p_Id INT)
BEGIN
    DELETE FROM Rol WHERE Id = p_Id;
END $$

DELIMITER ;


-- ── Trabajador (cuenta propia) ─────────────────────────────────────────────

DELIMITER $$

DROP PROCEDURE IF EXISTS sp_trabajador_ObtenerHash $$
CREATE PROCEDURE sp_trabajador_ObtenerHash(IN p_Id INT)
BEGIN
    SELECT Password FROM Trabajador WHERE Id = p_Id LIMIT 1;
END $$

DROP PROCEDURE IF EXISTS sp_trabajador_ActualizarEmail $$
CREATE PROCEDURE sp_trabajador_ActualizarEmail(IN p_Id INT, IN p_Email VARCHAR(150))
BEGIN
    UPDATE Trabajador SET Email = p_Email WHERE Id = p_Id;
END $$

DROP PROCEDURE IF EXISTS sp_trabajador_ActualizarPassword $$
CREATE PROCEDURE sp_trabajador_ActualizarPassword(IN p_Id INT, IN p_Password VARCHAR(255))
BEGIN
    UPDATE Trabajador SET Password = p_Password WHERE Id = p_Id;
END $$

DELIMITER ;


-- ── Categorías ─────────────────────────────────────────────────────────────

DELIMITER $$

DROP PROCEDURE IF EXISTS sp_categoria_Listar $$
CREATE PROCEDURE sp_categoria_Listar()
BEGIN
    SELECT 
        c.Id, 
        c.Nombre, 
        c.Descripcion, 
        c.Icono, 
        c.Color, 
        c.ColorFondo,
        (SELECT COUNT(p.Id) FROM Producto p WHERE p.IdCategoria = c.Id) AS TotalProductos,
        (SELECT COUNT(p.Id) FROM Producto p WHERE p.IdCategoria = c.Id AND p.Estado = 'activo') AS ProductosActivos,
        COALESCE((SELECT SUM(p.UnidadesVendidas) FROM Producto p WHERE p.IdCategoria = c.Id), 0) AS TotalVendidos
    FROM Categoria c
    ORDER BY c.Nombre;
END $$

DROP PROCEDURE IF EXISTS sp_categoria_ObtenerPorId $$
CREATE PROCEDURE sp_categoria_ObtenerPorId(IN p_Id INT)
BEGIN
    SELECT Id, Nombre, Descripcion, Icono, Color, ColorFondo
    FROM Categoria
    WHERE Id = p_Id LIMIT 1;
END $$

DROP PROCEDURE IF EXISTS sp_categoria_Guardar $$
CREATE PROCEDURE sp_categoria_Guardar(
    IN p_Id INT, 
    IN p_Nombre VARCHAR(100), 
    IN p_Descripcion VARCHAR(255), 
    IN p_Icono VARCHAR(50), 
    IN p_Color VARCHAR(7), 
    IN p_ColorFondo VARCHAR(9)
)
BEGIN
    IF p_Id IS NULL OR p_Id <= 0 THEN
        INSERT INTO Categoria (Nombre, Descripcion, Icono, Color, ColorFondo)
        VALUES (p_Nombre, p_Descripcion, p_Icono, p_Color, p_ColorFondo);
        SELECT LAST_INSERT_ID() AS NuevoId;
    ELSE
        UPDATE Categoria
        SET Nombre = p_Nombre,
            Descripcion = p_Descripcion,
            Icono = p_Icono,
            Color = p_Color,
            ColorFondo = p_ColorFondo
        WHERE Id = p_Id;
        SELECT p_Id AS NuevoId;
    END IF;
END $$

DROP PROCEDURE IF EXISTS sp_categoria_Eliminar $$
CREATE PROCEDURE sp_categoria_Eliminar(IN p_Id INT)
BEGIN
    DECLARE v_CantProductos INT;
    SELECT COUNT(*) INTO v_CantProductos FROM Producto WHERE IdCategoria = p_Id AND Estado = 'activo';
    IF v_CantProductos > 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No se puede eliminar la categoría porque tiene productos asociados';
    ELSE
        DELETE FROM Categoria WHERE Id = p_Id;
    END IF;
END $$

DELIMITER ;

-- ── Proveedores ────────────────────────────────────────────────────────────

DELIMITER $$

DROP PROCEDURE IF EXISTS sp_proveedor_Resumen $$
CREATE PROCEDURE sp_proveedor_Resumen()
BEGIN
    SELECT 
        (SELECT COUNT(*) FROM Proveedor) AS Total,
        (SELECT COUNT(*) FROM Proveedor WHERE Estado = 'activo') AS Activos,
        (SELECT COUNT(DISTINCT IdCategoria) FROM ProveedorCategoria) AS CategoriasAbastecidas;
END $$

DROP PROCEDURE IF EXISTS sp_proveedor_Listar $$
CREATE PROCEDURE sp_proveedor_Listar(
    IN p_Buscar VARCHAR(100),
    IN p_Limit INT,
    IN p_Offset INT,
    IN p_SortDesc BOOLEAN
)
BEGIN
    SELECT 
        p.Id, p.Nombre, p.Contacto, p.Ruc, p.Email, p.Telefono, p.Direccion, p.CondicionPago, p.Estado,
        (SELECT CONCAT('[', COALESCE(GROUP_CONCAT(IdCategoria), ''), ']') FROM ProveedorCategoria WHERE IdProveedor = p.Id) AS CategoriasIds,
        (SELECT GROUP_CONCAT(c.Nombre SEPARATOR ', ') FROM ProveedorCategoria pc JOIN Categoria c ON c.Id = pc.IdCategoria WHERE pc.IdProveedor = p.Id) AS CategoriasNombres,
        (SELECT COUNT(Id) FROM Producto WHERE IdProveedor = p.Id) AS TotalProductosAportados
    FROM Proveedor p
    WHERE (p_Buscar IS NULL OR p_Buscar = '' OR p.Nombre LIKE CONCAT('%', p_Buscar, '%') OR p.Ruc LIKE CONCAT('%', p_Buscar, '%') OR p.Contacto LIKE CONCAT('%', p_Buscar, '%'))
    ORDER BY 
      CASE WHEN p_SortDesc = TRUE THEN p.Id END DESC,
      CASE WHEN p_SortDesc = FALSE THEN p.Id END ASC
    LIMIT p_Limit OFFSET p_Offset;
END $$

DROP PROCEDURE IF EXISTS sp_proveedor_Contar $$
CREATE PROCEDURE sp_proveedor_Contar(
    IN p_Buscar VARCHAR(100)
)
BEGIN
    SELECT COUNT(p.Id) AS Total
    FROM Proveedor p
    WHERE (p_Buscar IS NULL OR p_Buscar = '' OR p.Nombre LIKE CONCAT('%', p_Buscar, '%') OR p.Ruc LIKE CONCAT('%', p_Buscar, '%') OR p.Contacto LIKE CONCAT('%', p_Buscar, '%'));
END $$

DROP PROCEDURE IF EXISTS sp_proveedor_ObtenerPorId $$
CREATE PROCEDURE sp_proveedor_ObtenerPorId(IN p_Id INT)
BEGIN
    SELECT 
        p.Id, p.Nombre, p.Contacto, p.Ruc, p.Email, p.Telefono, p.Direccion, p.CondicionPago, p.Estado,
        (SELECT CONCAT('[', COALESCE(GROUP_CONCAT(IdCategoria), ''), ']') FROM ProveedorCategoria WHERE IdProveedor = p.Id) AS CategoriasIds
    FROM Proveedor p
    WHERE p.Id = p_Id LIMIT 1;
END $$

DROP PROCEDURE IF EXISTS sp_proveedor_DetalleProductos $$
CREATE PROCEDURE sp_proveedor_DetalleProductos(IN p_Id INT)
BEGIN
    SELECT Id, Codigo, Nombre, Stock, StockMinimo, PrecioCompra
    FROM Producto
    WHERE IdProveedor = p_Id AND Estado = 'activo';
END $$

DROP PROCEDURE IF EXISTS sp_proveedor_DetalleMovimientos $$
CREATE PROCEDURE sp_proveedor_DetalleMovimientos(IN p_Id INT)
BEGIN
    SELECT m.Id, m.Fecha, m.Cantidad, p.Nombre AS ProductoNombre
    FROM MovimientoInventario m
    INNER JOIN Producto p ON m.IdProducto = p.Id
    WHERE m.IdProveedor = p_Id
    ORDER BY m.Fecha DESC
    LIMIT 4;
END $$

DROP PROCEDURE IF EXISTS sp_proveedor_Guardar $$
CREATE PROCEDURE sp_proveedor_Guardar(
    IN p_Id INT,
    IN p_Nombre VARCHAR(150),
    IN p_Contacto VARCHAR(100),
    IN p_Ruc VARCHAR(20),
    IN p_Email VARCHAR(150),
    IN p_Telefono VARCHAR(30),
    IN p_Direccion VARCHAR(255),
    IN p_CondicionPago VARCHAR(20),
    IN p_Estado VARCHAR(20)
)
BEGIN
    IF p_Id IS NULL OR p_Id <= 0 THEN
        INSERT INTO Proveedor (Nombre, Contacto, Ruc, Email, Telefono, Direccion, CondicionPago, Estado)
        VALUES (p_Nombre, p_Contacto, p_Ruc, p_Email, p_Telefono, p_Direccion, p_CondicionPago, p_Estado);
        SELECT LAST_INSERT_ID() AS NuevoId;
    ELSE
        UPDATE Proveedor
        SET Nombre = p_Nombre,
            Contacto = p_Contacto,
            Ruc = p_Ruc,
            Email = p_Email,
            Telefono = p_Telefono,
            Direccion = p_Direccion,
            CondicionPago = p_CondicionPago,
            Estado = p_Estado
        WHERE Id = p_Id;
        SELECT p_Id AS NuevoId;
    END IF;
END $$

DROP PROCEDURE IF EXISTS sp_proveedor_Eliminar $$
CREATE PROCEDURE sp_proveedor_Eliminar(IN p_Id INT)
BEGIN
    DECLARE v_CantProductos INT;
    SELECT COUNT(*) INTO v_CantProductos FROM Producto WHERE IdProveedor = p_Id AND Estado = 'activo';
    IF v_CantProductos > 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No se puede eliminar el proveedor porque tiene productos asociados';
    ELSE
        DELETE FROM Proveedor WHERE Id = p_Id;
    END IF;
END $$



DELIMITER ;

-- ── Productos ──────────────────────────────────────────────────────────────

DELIMITER $$

DROP PROCEDURE IF EXISTS sp_producto_Listar $$
CREATE PROCEDURE sp_producto_Listar(
    IN p_Buscar VARCHAR(100),
    IN p_IdCategoria INT,
    IN p_Estado VARCHAR(20),
    IN p_Limit INT,
    IN p_Offset INT,
    IN p_SortDesc BOOLEAN
)
BEGIN
    SELECT 
        p.Id, p.Codigo, p.Nombre, p.IdCategoria, c.Nombre AS CategoriaNombre, c.Color AS CategoriaColor, c.Icono AS CategoriaIcono,
        p.PrecioCompra, p.PrecioVenta, p.Stock, p.StockMinimo, p.Unidad, 
        p.Estado, p.IdProveedor, prov.Nombre AS ProveedorNombre, p.UnidadesVendidas, p.Imagen
    FROM Producto p
    INNER JOIN Categoria c ON p.IdCategoria = c.Id
    LEFT JOIN Proveedor prov ON p.IdProveedor = prov.Id
    WHERE (p_Buscar IS NULL OR p_Buscar = '' OR p.Nombre LIKE CONCAT('%', p_Buscar, '%') OR p.Codigo LIKE CONCAT('%', p_Buscar, '%'))
      AND (p_IdCategoria IS NULL OR p_IdCategoria = 0 OR p.IdCategoria = p_IdCategoria)
      AND (p_Estado IS NULL OR p_Estado = 'all' OR p.Estado = p_Estado)
    ORDER BY 
      CASE WHEN p_SortDesc = TRUE THEN p.Id END DESC,
      CASE WHEN p_SortDesc = FALSE THEN p.Id END ASC
    LIMIT p_Limit OFFSET p_Offset;
END $$

DROP PROCEDURE IF EXISTS sp_producto_Contar $$
CREATE PROCEDURE sp_producto_Contar(
    IN p_Buscar VARCHAR(100),
    IN p_IdCategoria INT,
    IN p_Estado VARCHAR(20)
)
BEGIN
    SELECT COUNT(p.Id) AS Total
    FROM Producto p
    WHERE (p_Buscar IS NULL OR p_Buscar = '' OR p.Nombre LIKE CONCAT('%', p_Buscar, '%') OR p.Codigo LIKE CONCAT('%', p_Buscar, '%'))
      AND (p_IdCategoria IS NULL OR p_IdCategoria = 0 OR p.IdCategoria = p_IdCategoria)
      AND (p_Estado IS NULL OR p_Estado = 'all' OR p.Estado = p_Estado);
END $$

DROP PROCEDURE IF EXISTS sp_producto_ObtenerPorId $$
CREATE PROCEDURE sp_producto_ObtenerPorId(IN p_Id INT)
BEGIN
    SELECT 
        p.Id, p.Codigo, p.Nombre, p.IdCategoria, c.Nombre AS CategoriaNombre, 
        p.PrecioCompra, p.PrecioVenta, p.Stock, p.StockMinimo, p.Unidad, 
        p.Estado, p.IdProveedor, prov.Nombre AS ProveedorNombre, p.UnidadesVendidas, p.Imagen
    FROM Producto p
    INNER JOIN Categoria c ON p.IdCategoria = c.Id
    LEFT JOIN Proveedor prov ON p.IdProveedor = prov.Id
    WHERE p.Id = p_Id LIMIT 1;
END $$

DROP PROCEDURE IF EXISTS sp_producto_Guardar $$
CREATE PROCEDURE sp_producto_Guardar(
    IN p_Id INT, 
    IN p_Codigo VARCHAR(20), 
    IN p_Nombre VARCHAR(200), 
    IN p_IdCategoria INT, 
    IN p_PrecioCompra DECIMAL(10,2), 
    IN p_PrecioVenta DECIMAL(10,2), 
    IN p_Stock INT,
    IN p_StockMinimo INT, 
    IN p_Unidad VARCHAR(10), 
    IN p_Estado VARCHAR(20), 
    IN p_IdProveedor INT, 
    IN p_Imagen LONGTEXT
)
BEGIN
    IF p_Id IS NULL OR p_Id <= 0 THEN
        INSERT INTO Producto (Codigo, Nombre, IdCategoria, PrecioCompra, PrecioVenta, Stock, StockMinimo, Unidad, Estado, IdProveedor, UnidadesVendidas, Imagen)
        VALUES (p_Codigo, p_Nombre, p_IdCategoria, p_PrecioCompra, p_PrecioVenta, p_Stock, p_StockMinimo, p_Unidad, p_Estado, p_IdProveedor, 0, p_Imagen);
        SELECT LAST_INSERT_ID() AS NuevoId;
    ELSE
        UPDATE Producto
        SET Codigo = p_Codigo,
            Nombre = p_Nombre,
            IdCategoria = p_IdCategoria,
            PrecioCompra = p_PrecioCompra,
            PrecioVenta = p_PrecioVenta,
            Stock = p_Stock,
            StockMinimo = p_StockMinimo,
            Unidad = p_Unidad,
            Estado = p_Estado,
            IdProveedor = p_IdProveedor,
            Imagen = CASE WHEN p_Imagen IS NULL THEN Imagen WHEN p_Imagen = '' THEN NULL ELSE p_Imagen END
        WHERE Id = p_Id;
        SELECT p_Id AS NuevoId;
    END IF;
END $$

DROP PROCEDURE IF EXISTS sp_producto_Eliminar $$
CREATE PROCEDURE sp_producto_Eliminar(IN p_Id INT)
BEGIN
    UPDATE Producto SET Estado = 'inactivo' WHERE Id = p_Id;
END $$

DROP PROCEDURE IF EXISTS sp_producto_VerificarCodigoUnico $$
CREATE PROCEDURE sp_producto_VerificarCodigoUnico(IN p_Id INT, IN p_Codigo VARCHAR(20))
BEGIN
    SELECT COUNT(*) AS Existe
    FROM Producto
    WHERE Codigo = p_Codigo AND Id != p_Id;
END $$

DELIMITER ;

-- ── Inventario ─────────────────────────────────────────────────────────────

DELIMITER $$

DROP PROCEDURE IF EXISTS sp_inventario_ListarMovimientos $$
CREATE PROCEDURE sp_inventario_ListarMovimientos(
    IN p_IdProducto INT, 
    IN p_Tipo VARCHAR(20),
    IN p_Limit INT,
    IN p_Offset INT
)
BEGIN
    SELECT 
        m.Id, m.Fecha, m.Tipo, m.IdProducto, p.Nombre AS ProductoNombre,
        m.Cantidad, m.Motivo, m.IdProveedor, prov.Nombre AS ProveedorNombre, 
        m.IdTrabajador, t.Nombre AS TrabajadorNombre
    FROM MovimientoInventario m
    INNER JOIN Producto p ON m.IdProducto = p.Id
    LEFT JOIN Proveedor prov ON m.IdProveedor = prov.Id
    INNER JOIN Trabajador t ON m.IdTrabajador = t.Id
    WHERE (p_IdProducto IS NULL OR p_IdProducto = 0 OR m.IdProducto = p_IdProducto)
      AND (p_Tipo IS NULL OR p_Tipo = 'all' OR p_Tipo = '' OR m.Tipo = p_Tipo)
    ORDER BY m.Fecha DESC
    LIMIT p_Limit OFFSET p_Offset;
END $$

DROP PROCEDURE IF EXISTS sp_inventario_ContarMovimientos $$
CREATE PROCEDURE sp_inventario_ContarMovimientos(
    IN p_IdProducto INT, 
    IN p_Tipo VARCHAR(20)
)
BEGIN
    SELECT COUNT(m.Id) AS Total
    FROM MovimientoInventario m
    WHERE (p_IdProducto IS NULL OR p_IdProducto = 0 OR m.IdProducto = p_IdProducto)
      AND (p_Tipo IS NULL OR p_Tipo = 'all' OR p_Tipo = '' OR m.Tipo = p_Tipo);
END $$

DROP PROCEDURE IF EXISTS sp_inventario_ProductosBajoStock $$
CREATE PROCEDURE sp_inventario_ProductosBajoStock()
BEGIN
    SELECT 
        p.Id, p.Codigo, p.Nombre, p.Stock, p.StockMinimo, p.Imagen, p.Unidad, c.Nombre AS CategoriaNombre, c.Color AS CategoriaColor, c.Icono AS CategoriaIcono
    FROM Producto p
    LEFT JOIN Categoria c ON p.IdCategoria = c.Id
    WHERE p.Estado = 'activo' AND p.Stock <= p.StockMinimo
    ORDER BY (p.Stock - p.StockMinimo) ASC;
END $$

DROP PROCEDURE IF EXISTS sp_producto_ListarSimples $$
CREATE PROCEDURE sp_producto_ListarSimples()
BEGIN
    SELECT Id, Nombre, Stock
    FROM Producto
    WHERE Estado = 'activo'
    ORDER BY Nombre;
END $$

DROP PROCEDURE IF EXISTS sp_inventario_RegistrarAjuste $$
CREATE PROCEDURE sp_inventario_RegistrarAjuste(
    IN p_IdProducto INT, 
    IN p_Cantidad INT, 
    IN p_Tipo VARCHAR(10), 
    IN p_Motivo VARCHAR(255), 
    IN p_IdTrabajador INT,
    IN p_IdProveedor INT
)
BEGIN
    DECLARE v_StockActual INT;
    DECLARE v_NuevoStock INT;

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    SELECT Stock INTO v_StockActual FROM Producto WHERE Id = p_IdProducto FOR UPDATE;

    INSERT INTO MovimientoInventario (Fecha, Tipo, IdProducto, Cantidad, Motivo, IdTrabajador, IdProveedor)
    VALUES (NOW(), p_Tipo, p_IdProducto, p_Cantidad, p_Motivo, p_IdTrabajador, p_IdProveedor);

    IF p_Tipo = 'entrada' THEN
        SET v_NuevoStock = v_StockActual + p_Cantidad;
        UPDATE Producto SET Stock = v_NuevoStock WHERE Id = p_IdProducto;
    ELSEIF p_Tipo = 'salida' THEN
        SET v_NuevoStock = v_StockActual - p_Cantidad;
        IF v_NuevoStock < 0 THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stock insuficiente para realizar la salida';
        ELSE
            UPDATE Producto SET Stock = v_NuevoStock WHERE Id = p_IdProducto;
        END IF;
    END IF;

    COMMIT;
END $$

DROP PROCEDURE IF EXISTS sp_inventario_Resumen $$
CREATE PROCEDURE sp_inventario_Resumen()
BEGIN
    SELECT 
        (SELECT COUNT(*) FROM Producto WHERE Estado = 'activo' AND Stock > StockMinimo) AS StockOptimo,
        (SELECT COUNT(*) FROM Producto WHERE Estado = 'activo' AND Stock <= StockMinimo AND Stock > 0) AS StockBajo,
        (SELECT COUNT(*) FROM Producto WHERE Estado = 'activo' AND Stock <= 0) AS SinStock,
        (SELECT COALESCE(SUM(Stock * PrecioCompra), 0) FROM Producto WHERE Estado = 'activo') AS ValorTotal;
END $$

DELIMITER ;

-- ── Trabajadores ───────────────────────────────────────────────────────────

DELIMITER $$

DROP PROCEDURE IF EXISTS sp_trabajador_Listar $$
CREATE PROCEDURE sp_trabajador_Listar()
BEGIN
    SELECT 
        t.Id, t.Nombre, t.IdRol, r.Nombre AS RolNombre, t.Email, 
        t.Telefono, t.Direccion, t.Estado, t.FechaIngreso, t.Salario, 
        t.Avatar, t.ColorAvatar
    FROM Trabajador t
    INNER JOIN Rol r ON t.IdRol = r.Id
    ORDER BY t.Nombre;
END $$

DROP PROCEDURE IF EXISTS sp_trabajador_ObtenerPorId $$
CREATE PROCEDURE sp_trabajador_ObtenerPorId(IN p_Id INT)
BEGIN
    SELECT 
        t.Id, t.Nombre, t.IdRol, r.Nombre AS RolNombre, t.Email, 
        t.Telefono, t.Direccion, t.Estado, t.FechaIngreso, t.Salario, 
        t.Avatar, t.ColorAvatar
    FROM Trabajador t
    INNER JOIN Rol r ON t.IdRol = r.Id
    WHERE t.Id = p_Id LIMIT 1;
END $$

DROP PROCEDURE IF EXISTS sp_trabajador_Guardar $$
CREATE PROCEDURE sp_trabajador_Guardar(
    IN p_Id INT, 
    IN p_Nombre VARCHAR(100), 
    IN p_IdRol INT, 
    IN p_Email VARCHAR(150), 
    IN p_Password VARCHAR(255), 
    IN p_Telefono VARCHAR(30), 
    IN p_Direccion VARCHAR(255), 
    IN p_Estado VARCHAR(20), 
    IN p_Salario DECIMAL(10,2), 
    IN p_Avatar VARCHAR(5), 
    IN p_ColorAvatar VARCHAR(7)
)
BEGIN
    IF p_Id IS NULL OR p_Id <= 0 THEN
        INSERT INTO Trabajador (Nombre, IdRol, Email, Password, Telefono, Direccion, Estado, FechaIngreso, Salario, Avatar, ColorAvatar)
        VALUES (p_Nombre, p_IdRol, p_Email, p_Password, p_Telefono, p_Direccion, p_Estado, CURDATE(), p_Salario, p_Avatar, p_ColorAvatar);
        SELECT LAST_INSERT_ID() AS NuevoId;
    ELSE
        UPDATE Trabajador
        SET Nombre = p_Nombre,
            IdRol = p_IdRol,
            Email = p_Email,
            Password = CASE WHEN p_Password IS NULL OR p_Password = '' THEN Password ELSE p_Password END,
            Telefono = p_Telefono,
            Direccion = p_Direccion,
            Estado = p_Estado,
            Salario = p_Salario,
            Avatar = p_Avatar,
            ColorAvatar = p_ColorAvatar
        WHERE Id = p_Id;
        SELECT p_Id AS NuevoId;
    END IF;
END $$

DROP PROCEDURE IF EXISTS sp_trabajador_Eliminar $$
CREATE PROCEDURE sp_trabajador_Eliminar(IN p_Id INT)
BEGIN
    UPDATE Trabajador SET Estado = 'inactivo' WHERE Id = p_Id;
END $$

DELIMITER ;
