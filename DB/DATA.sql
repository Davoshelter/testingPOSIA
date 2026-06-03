USE electroshop_db;



--  Módulos del sistema (17)

INSERT INTO Modulo (Clave, Nombre, Orden) VALUES
    ('dashboard',   'Dashboard',            1),
    ('pos',         'Punto de Venta',       2),
    ('caja',        'Corte de Caja',        3),
    ('products',    'Productos',            4),
    ('inventory',   'Inventario',           5),
    ('categories',  'Categorías',           6),
    ('workers',     'Trabajadores',         7),
    ('customers',   'Clientes',             8),
    ('suppliers',   'Proveedores',          9),
    ('purchases',   'Órdenes de Compra',   10),
    ('returns',     'Devoluciones',        11),
    ('sales',       'Historial de Ventas', 12),
    ('reports',     'Reportes',            13),
    ('quotations',  'Cotizaciones',        14),
    ('pendientes',  'Pendientes',          15),
    ('roles',       'Roles y Permisos',    16),
    ('config',      'Configuración',       17);



--  Métodos de pago (5)

INSERT INTO MetodoPago (Clave, Nombre, Icono, Activo, Banco, NombreCuenta, NumeroCuenta, Titular) VALUES
    ('efectivo',      'Efectivo',                   'fa-money-bill',       TRUE,  NULL,                 NULL,               NULL,           NULL),
    ('tarjeta',       'Tarjeta Débito / Crédito',   'fa-credit-card',      TRUE,  'Banco BCP Bolivia',  'ElectroShop SRL',  '1234567890',   NULL),
    ('transferencia', 'Transferencia Bancaria',      'fa-building-columns', TRUE,  'Banco Bisa Bolivia', NULL,               '100123456789', 'ElectroShop Distribuidora SRL'),
    ('qr',            'QR Pago Simple',              'fa-qrcode',           TRUE,  NULL,                 NULL,               NULL,           NULL),
    ('delivery',      'Delivery (cobro al retirar)', 'fa-motorcycle',       TRUE,  NULL,                 NULL,               NULL,           NULL);



--  Roles (5)
--  IDs resultantes: Administrador=1, Cajero/a=2, Supervisor/a=3,
--  Operativo=4, Contabilidad=5

INSERT INTO Rol (Nombre, Descripcion, Color, EsSistema) VALUES
    ('Administrador', 'Acceso total al sistema',                    '#3b82f6', TRUE),
    ('Cajero/a',      'POS, ventas, clientes y cotizaciones',       '#10b981', TRUE),
    ('Supervisor/a',  'Acceso total excepto roles y configuración', '#8b5cf6', TRUE),
    ('Operativo',     'Bodega, inventario y asistencia',            '#f59e0b', FALSE),
    ('Contabilidad',  'Reportes, finanzas y análisis',              '#06b6d4', FALSE);


--  Permisos — Administrador (IdRol=1) — acceso total

INSERT INTO RolPermiso (IdRol, IdModulo, Leer, Crear, Editar, Eliminar) VALUES
    (1,  1, TRUE, FALSE, FALSE, FALSE),
    (1,  2, TRUE, TRUE,  FALSE, FALSE),
    (1,  3, TRUE, TRUE,  FALSE, FALSE),
    (1,  4, TRUE, TRUE,  TRUE,  TRUE),
    (1,  5, TRUE, FALSE, TRUE,  FALSE),
    (1,  6, TRUE, TRUE,  TRUE,  TRUE),
    (1,  7, TRUE, TRUE,  TRUE,  TRUE),
    (1,  8, TRUE, TRUE,  TRUE,  TRUE),
    (1,  9, TRUE, TRUE,  TRUE,  TRUE),
    (1, 10, TRUE, TRUE,  TRUE,  TRUE),
    (1, 11, TRUE, FALSE, FALSE, FALSE),
    (1, 12, TRUE, TRUE,  FALSE, FALSE),
    (1, 13, TRUE, FALSE, FALSE, FALSE),
    (1, 14, TRUE, TRUE,  TRUE,  TRUE),
    (1, 15, TRUE, FALSE, TRUE,  FALSE),
    (1, 16, TRUE, TRUE,  TRUE,  TRUE),
    (1, 17, TRUE, FALSE, TRUE,  FALSE);


--  Permisos — Cajero/a (IdRol=2)

INSERT INTO RolPermiso (IdRol, IdModulo, Leer, Crear, Editar, Eliminar) VALUES
    (2,  1, TRUE,  FALSE, FALSE, FALSE),
    (2,  2, TRUE,  TRUE,  FALSE, FALSE),
    (2,  3, TRUE,  TRUE,  FALSE, FALSE),
    (2,  4, TRUE,  FALSE, FALSE, FALSE),
    (2,  5, TRUE,  FALSE, FALSE, FALSE),
    (2,  6, TRUE,  FALSE, FALSE, FALSE),
    (2,  7, FALSE, FALSE, FALSE, FALSE),
    (2,  8, TRUE,  TRUE,  TRUE,  FALSE),
    (2,  9, FALSE, FALSE, FALSE, FALSE),
    (2, 10, FALSE, FALSE, FALSE, FALSE),
    (2, 11, TRUE,  TRUE,  FALSE, FALSE),
    (2, 12, TRUE,  FALSE, FALSE, FALSE),
    (2, 13, FALSE, FALSE, FALSE, FALSE),
    (2, 14, TRUE,  TRUE,  TRUE,  FALSE),
    (2, 15, FALSE, FALSE, FALSE, FALSE),
    (2, 16, FALSE, FALSE, FALSE, FALSE),
    (2, 17, FALSE, FALSE, FALSE, FALSE);


--  Permisos — Supervisor/a (IdRol=3)
INSERT INTO RolPermiso (IdRol, IdModulo, Leer, Crear, Editar, Eliminar) VALUES
    (3,  1, TRUE,  FALSE, FALSE, FALSE),
    (3,  2, TRUE,  TRUE,  FALSE, FALSE),
    (3,  3, TRUE,  TRUE,  FALSE, FALSE),
    (3,  4, TRUE,  TRUE,  TRUE,  FALSE),
    (3,  5, TRUE,  FALSE, TRUE,  FALSE),
    (3,  6, TRUE,  TRUE,  TRUE,  FALSE),
    (3,  7, TRUE,  FALSE, TRUE,  FALSE),
    (3,  8, TRUE,  TRUE,  TRUE,  FALSE),
    (3,  9, TRUE,  TRUE,  TRUE,  FALSE),
    (3, 10, TRUE,  TRUE,  TRUE,  FALSE),
    (3, 11, TRUE,  TRUE,  FALSE, FALSE),
    (3, 12, TRUE,  FALSE, FALSE, FALSE),
    (3, 13, TRUE,  FALSE, FALSE, FALSE),
    (3, 14, TRUE,  TRUE,  TRUE,  FALSE),
    (3, 15, TRUE,  FALSE, TRUE,  FALSE),
    (3, 16, FALSE, FALSE, FALSE, FALSE),
    (3, 17, TRUE,  FALSE, FALSE, FALSE);


--  Permisos — Operativo (IdRol=4)
INSERT INTO RolPermiso (IdRol, IdModulo, Leer, Crear, Editar, Eliminar) VALUES
    (4,  1, TRUE,  FALSE, FALSE, FALSE),
    (4,  2, FALSE, FALSE, FALSE, FALSE),
    (4,  3, FALSE, FALSE, FALSE, FALSE),
    (4,  4, TRUE,  FALSE, FALSE, FALSE),
    (4,  5, TRUE,  FALSE, TRUE,  FALSE),
    (4,  6, TRUE,  FALSE, FALSE, FALSE),
    (4,  7, FALSE, FALSE, FALSE, FALSE),
    (4,  8, FALSE, FALSE, FALSE, FALSE),
    (4,  9, TRUE,  FALSE, FALSE, FALSE),
    (4, 10, TRUE,  TRUE,  FALSE, FALSE),
    (4, 11, TRUE,  FALSE, FALSE, FALSE),
    (4, 12, FALSE, FALSE, FALSE, FALSE),
    (4, 13, FALSE, FALSE, FALSE, FALSE),
    (4, 14, FALSE, FALSE, FALSE, FALSE),
    (4, 15, FALSE, FALSE, FALSE, FALSE),
    (4, 16, FALSE, FALSE, FALSE, FALSE),
    (4, 17, FALSE, FALSE, FALSE, FALSE);


--  Permisos — Contabilidad (IdRol=5)

INSERT INTO RolPermiso (IdRol, IdModulo, Leer, Crear, Editar, Eliminar) VALUES
    (5,  1, TRUE,  FALSE, FALSE, FALSE),
    (5,  2, FALSE, FALSE, FALSE, FALSE),
    (5,  3, TRUE,  FALSE, FALSE, FALSE),
    (5,  4, TRUE,  FALSE, FALSE, FALSE),
    (5,  5, TRUE,  FALSE, FALSE, FALSE),
    (5,  6, TRUE,  FALSE, FALSE, FALSE),
    (5,  7, TRUE,  FALSE, FALSE, FALSE),
    (5,  8, TRUE,  FALSE, FALSE, FALSE),
    (5,  9, TRUE,  FALSE, FALSE, FALSE),
    (5, 10, TRUE,  FALSE, FALSE, FALSE),
    (5, 11, TRUE,  FALSE, FALSE, FALSE),
    (5, 12, TRUE,  FALSE, FALSE, FALSE),
    (5, 13, TRUE,  FALSE, FALSE, FALSE),
    (5, 14, TRUE,  FALSE, FALSE, FALSE),
    (5, 15, TRUE,  FALSE, TRUE,  FALSE),
    (5, 16, FALSE, FALSE, FALSE, FALSE),
    (5, 17, TRUE,  FALSE, FALSE, FALSE);



--  Configuracion (singleton Id=1)
INSERT INTO Configuracion (
    Id,
    Nombre, RazonSocial, Ruc, Direccion, Ciudad, Pais,
    Telefono, Celular, Email, SitioWeb, RegimenTributario,
    LogoImagen,
    Iva, PrefijoFactura, SecuencialFactura, SecuencialCotizacion,
    MonedaBase, SimboloMoneda, MonedaVisualizacion, TipoCambio,
    MensajeRecibo, PieFactura,
    PlantillaRecibo, PlantillaCotizacion,
    CodigoPaisWhatsapp, MensajeWhatsapp,
    ClaveFirmaDigital
) VALUES (
    1,
    'ElectroShop',
    'ElectroShop Distribuidora SRL',
    '8765432',
    'Av. Blanco Galindo Km 4, Local 12',
    'Cochabamba',
    'Bolivia',
    '+591 4-452-3456',
    '+591 70-012-345',
    'ventas@electroshop.bo',
    'www.electroshop.bo',
    'Régimen General',
    'images/logos/logoPRUEBA.png',
    13.00,
    'F-001',
    43,
    11,
    'USD',
    'Bs.',
    'Bs.',
    9.3500,
    '¡Gracias por elegir ElectroShop! Todos nuestros productos tienen garantía oficial.',
    'ElectroShop · Garantía incluida · Conserve su comprobante · www.electroshop.bo',
    'T1',
    'T1',
    '591',
    'Saludos {cliente}, te escribe {usuario} de {negocio}. Adjunto tu cotización #{numero} por un total de {total}. Oferta válida hasta el {vencimiento}. ¡Estamos para servirte!',
    'ELECTRO-SHOP-KEY-2026'
);


--  PendienteConfiguracion (singleton Id=1)
INSERT INTO PendienteConfiguracion (Id, Ahorros, Gastos, Facturas, Alquiler)
VALUES (1, 0.00, 0.00, 0.00, 0.00);



INSERT INTO Trabajador
    (Nombre, IdRol, Email, Password, Estado, FechaIngreso, Salario, Avatar, ColorAvatar)
VALUES
    ('Administrador',  1, 'admin@admin.com',            '$2y$10$eiYNr..NkDeuFtvh66BORebKqx6t736OgqxdmWXGTtKC.2hYfKX0.', 'activo', CURDATE(), 0.00,    'AD', '#3b82f6'),
    ('Carlos Mamani',  2, 'cajero@cajero.com',           '$2y$10$m39xGHkFjKQhqxyEOIucUeFz0AjziaArd1CH2atXl9weaSQ8oaFTu', 'activo', CURDATE(), 2800.00, 'CM', '#10b981'),
    ('Sofía Herrera',  3, 'supervisor@supervisor.com',   '$2y$10$m39xGHkFjKQhqxyEOIucUeFz0AjziaArd1CH2atXl9weaSQ8oaFTu', 'activo', CURDATE(), 4200.00, 'SH', '#8b5cf6'),
    ('Luis Quispe',    4, 'operativo@operativo.com',     '$2y$10$m39xGHkFjKQhqxyEOIucUeFz0AjziaArd1CH2atXl9weaSQ8oaFTu', 'activo', CURDATE(), 2500.00, 'LQ', '#f59e0b'),
    ('Ana Flores',     5, 'contabilidad@contabilidad.com','$2y$10$m39xGHkFjKQhqxyEOIucUeFz0AjziaArd1CH2atXl9weaSQ8oaFTu', 'activo', CURDATE(), 3500.00, 'AF', '#06b6d4');


--  Categorías del prototipo
INSERT INTO Categoria (Id, Nombre, Descripcion, Icono, Color, ColorFondo) VALUES
    (1, 'Cables y Adaptadores', 'Cables USB, HDMI, auxiliares, hubs y adaptadores', 'fa-plug', '#3b82f6', '#dbeafe'),
    (2, 'Audio y Sonido', 'Auriculares, parlantes bluetooth, micrófonos y soundbars', 'fa-headphones', '#8b5cf6', '#ede9fe'),
    (3, 'Fotografía y Video', 'Cámaras de acción, gimbals, trípodes, memorias SD y accesorios', 'fa-camera', '#f97316', '#ffedd5'),
    (4, 'Drones', 'Drones DJI y Holy Stone, baterías, controles y accesorios de vuelo', 'fa-helicopter', '#06b6d4', '#cffafe'),
    (5, 'Smartphones y Acces.', 'Cargadores, power banks, fundas, soportes y accesorios móviles', 'fa-mobile-screen', '#10b981', '#d1fae5'),
    (6, 'Cómputo y Periféricos', 'Laptops, teclados, mouses, monitores, SSDs y RAM', 'fa-laptop', '#f59e0b', '#fef3c7'),
    (7, 'Gaming', 'Controles, auriculares gaming, teclados, mouses y accesorios gamer', 'fa-gamepad', '#ef4444', '#fee2e2'),
    (8, 'Redes y Streaming', 'Routers WiFi 6, repetidores, switches, Chromecast y streaming', 'fa-wifi', '#ec4899', '#fce7f3');


--  Proveedores del prototipo
INSERT INTO Proveedor (Id, Nombre, Contacto, Ruc, Email, Telefono, Direccion, CondicionPago, Estado) VALUES
    (1, 'CablesTech Bolivia Importaciones', 'Rodrigo Saavedra', '1023456789', 'ventas@cablestech.bo', '+591 4-452-3100', 'Av. Blanco Galindo Km 4, Cbba.', '30 días', 'activo'),
    (2, 'Audio Premium Distribuciones', 'Carolina Méndez', '2034567890', 'pedidos@audiopremium.bo', '+591 4-453-4200', 'Av. Oquendo 567, Cbba.', '30 días', 'activo'),
    (3, 'FotoVideo Import Bolivia', 'Ignacio Varela', '3045678901', 'ventas@fotovideo.bo', '+591 4-454-5300', 'Calle Lanza 890, Cbba.', '15 días', 'activo'),
    (4, 'DJI Bolivia Distribuidor Oficial', 'Fernanda Arce', '4056789012', 'drones@djibolivia.bo', '+591 4-455-6400', 'Av. América 234, Cbba.', '45 días', 'activo'),
    (5, 'TechMobile Bolivia SRL', 'Luis Chang', '5067890123', 'pedidos@techmobile.bo', '+591 4-456-7500', 'Av. Heroínas 456, Cbba.', '30 días', 'activo'),
    (6, 'CompuImport Perifériocs Bolivia', 'Mercedes Quiroga', '6078901234', 'ventas@compuimport.bo', '+591 4-457-8600', 'Av. Blanco Galindo Km 2, Cbba.', '30 días', 'activo'),
    (7, 'GameZone Distribuciones Bolivia', 'Andrés Fuentes', '7089012345', 'pedidos@gamezone.bo', '+591 4-458-9700', 'Calle España 789, Cbba.', '45 días', 'activo'),
    (8, 'NetConnect Bolivia Redes', 'Valeria Cueto', '8090123456', 'ventas@netconnect.bo', '+591 4-459-0800', 'Av. Tadeo Haenke 1011, Cbba.', '15 días', 'activo');


--  Relación de Categorías y Proveedores (ProveedorCategoria)
INSERT INTO ProveedorCategoria (IdProveedor, IdCategoria) VALUES
    (1, 1),
    (2, 2),
    (3, 3),
    (4, 4),
    (5, 5),
    (6, 6),
    (7, 7),
    (8, 8);


--  Productos del prototipo (96 en total)
INSERT INTO Producto (Id, Codigo, Nombre, IdCategoria, PrecioCompra, PrecioVenta, Stock, StockMinimo, Unidad, Estado, IdProveedor, UnidadesVendidas, Imagen) VALUES
    (1, 'CAB001', 'Cable USB-C a USB-C Anker 240W 2m', 1, 8.00, 15.00, 45, 15, 'und', 'activo', 1, 280, 'public/images/productos/CAB001.webp'),
    (2, 'CAB002', 'Cable HDMI 4K 60Hz Ugreen 3m', 1, 7.00, 12.00, 60, 20, 'und', 'activo', 1, 320, 'public/images/productos/CAB002.webp'),
    (3, 'CAB003', 'Cable USB-A a Lightning iPhone 2m', 1, 6.00, 10.00, 55, 18, 'und', 'activo', 1, 290, 'public/images/productos/CAB003.webp'),
    (4, 'CAB004', 'Hub USB-C 7 en 1 Anker 555', 1, 22.00, 38.00, 28, 10, 'und', 'activo', 1, 145, 'public/images/productos/CAB004.webp'),
    (5, 'CAB005', 'Cable Auxiliar 3.5mm Trenzado 1.5m', 1, 3.00, 6.00, 80, 25, 'und', 'activo', 1, 420, 'public/images/productos/CAB005.webp'),
    (6, 'CAB006', 'Adaptador HDMI a VGA Full HD', 1, 8.00, 14.00, 35, 12, 'und', 'activo', 1, 185, 'public/images/productos/CAB006.webp'),
    (7, 'CAB007', 'Cable Micro-USB Trenzado 1m Ugreen', 1, 4.00, 7.00, 70, 20, 'und', 'activo', 1, 350, 'public/images/productos/CAB007.webp'),
    (8, 'CAB008', 'Adaptador USB-C a Jack 3.5mm', 1, 5.00, 9.00, 50, 15, 'und', 'activo', 1, 260, 'public/images/productos/CAB008.webp'),
    (9, 'CAB009', 'Cable DisplayPort 4K 144Hz 2m', 1, 12.00, 20.00, 22, 8, 'und', 'activo', 1, 110, 'public/images/productos/CAB009.webp'),
    (10, 'CAB010', 'Extensión USB 3.0 de 3m', 1, 7.00, 12.00, 38, 12, 'und', 'activo', 1, 195, 'public/images/productos/CAB010.webp'),
    (11, 'CAB011', 'Adaptador USB-C a HDMI 4K', 1, 10.00, 18.00, 32, 10, 'und', 'activo', 1, 168, 'public/images/productos/CAB011.webp'),
    (12, 'CAB012', 'Cable Ethernet Cat6 5m RJ45', 1, 5.00, 9.00, 42, 12, 'und', 'activo', 1, 210, 'public/images/productos/CAB012.webp'),
    (13, 'AUD001', 'Auriculares Sony WH-1000XM5 NC BT', 2, 280.00, 385.00, 8, 3, 'und', 'activo', 2, 42, 'public/images/productos/AUD001.webp'),
    (14, 'AUD002', 'Auriculares JBL Tune 770NC Bluetooth', 2, 85.00, 128.00, 12, 4, 'und', 'activo', 2, 68, 'public/images/productos/AUD002.webp'),
    (15, 'AUD003', 'TWS Samsung Galaxy Buds2 Pro', 2, 120.00, 178.00, 10, 3, 'und', 'activo', 2, 55, 'public/images/productos/AUD003.webp'),
    (16, 'AUD004', 'TWS Xiaomi Redmi Buds 4 Pro', 2, 45.00, 72.00, 20, 6, 'und', 'activo', 2, 115, 'public/images/productos/AUD004.webp'),
    (17, 'AUD005', 'Parlante Bluetooth JBL Charge 5', 2, 95.00, 148.00, 14, 5, 'und', 'activo', 2, 88, 'public/images/productos/AUD005.webp'),
    (18, 'AUD006', 'Parlante Bluetooth Sony SRS-XB43', 2, 110.00, 168.00, 10, 3, 'und', 'activo', 2, 62, 'public/images/productos/AUD006.webp'),
    (19, 'AUD007', 'Micrófono USB Blue Snowball iCE', 2, 45.00, 72.00, 8, 3, 'und', 'activo', 2, 38, 'public/images/productos/AUD007.webp'),
    (20, 'AUD008', 'Auriculares Gaming HyperX Cloud II', 2, 65.00, 98.00, 12, 4, 'und', 'activo', 2, 72, 'public/images/productos/AUD008.webp'),
    (21, 'AUD009', 'Parlante Portátil Anker SoundCore 3', 2, 38.00, 62.00, 18, 6, 'und', 'activo', 2, 95, 'public/images/productos/AUD009.webp'),
    (22, 'AUD010', 'Soundbar Xiaomi 2.0 80W BT', 2, 85.00, 132.00, 7, 2, 'und', 'activo', 2, 45, 'public/images/productos/AUD010.webp'),
    (23, 'AUD011', 'Auriculares In-Ear Jabra Elite 4 Active', 2, 58.00, 88.00, 14, 4, 'und', 'activo', 2, 78, 'public/images/productos/AUD011.webp'),
    (24, 'AUD012', 'Altavoz Portátil JBL Go 4', 2, 28.00, 45.00, 22, 7, 'und', 'activo', 2, 125, 'public/images/productos/AUD012.webp'),
    (25, 'FOT001', 'Cámara GoPro Hero 12 Black', 3, 320.00, 428.00, 6, 2, 'und', 'activo', 3, 28, 'public/images/productos/FOT001.webp'),
    (26, 'FOT002', 'Cámara Sony ZV-E10 Mirrorless Kit 16-50', 3, 580.00, 780.00, 4, 1, 'und', 'activo', 3, 15, 'public/images/productos/FOT002.webp'),
    (27, 'FOT003', 'Cámara de Acción AKASO V50 Elite 4K', 3, 75.00, 115.00, 10, 3, 'und', 'activo', 3, 52, 'public/images/productos/FOT003.webp'),
    (28, 'FOT004', 'Gimbal Zhiyun Smooth 5S para Celular', 3, 95.00, 148.00, 8, 2, 'und', 'activo', 3, 38, 'public/images/productos/FOT004.webp'),
    (29, 'FOT005', 'Memoria SD SanDisk Extreme 128GB V30', 3, 18.00, 28.00, 35, 10, 'und', 'activo', 3, 195, 'public/images/productos/FOT005.webp'),
    (30, 'FOT006', 'Memoria SD Samsung Pro Plus 256GB', 3, 28.00, 45.00, 25, 8, 'und', 'activo', 3, 148, 'public/images/productos/FOT006.webp'),
    (31, 'FOT007', 'Trípode Flexible Joby GorillaPod 3K', 3, 28.00, 45.00, 18, 5, 'und', 'activo', 3, 95, 'public/images/productos/FOT007.webp'),
    (32, 'FOT008', 'Ring Light LED 10" con Tripié y Soporte', 3, 22.00, 38.00, 20, 6, 'und', 'activo', 3, 125, 'public/images/productos/FOT008.webp'),
    (33, 'FOT009', 'Filtro ND Variable 58mm para Cámara', 3, 18.00, 30.00, 14, 4, 'und', 'activo', 3, 68, 'public/images/productos/FOT009.webp'),
    (34, 'FOT010', 'Batería Extra NP-FZ100 para Sony Alpha', 3, 22.00, 35.00, 20, 6, 'und', 'activo', 3, 88, 'public/images/productos/FOT010.webp'),
    (35, 'FOT011', 'Bolso Lowepro Fastpack BP 250 AW II', 3, 48.00, 75.00, 8, 2, 'und', 'activo', 3, 42, 'public/images/productos/FOT011.webp'),
    (36, 'FOT012', 'Control Remoto Wi-Fi para GoPro Hero 12', 3, 25.00, 40.00, 12, 4, 'und', 'activo', 3, 58, 'public/images/productos/FOT012.webp'),
    (37, 'DRO001', 'DJI Mini 4 Pro Drone 4K/60fps', 4, 680.00, 920.00, 5, 2, 'und', 'activo', 4, 18, 'public/images/productos/DRO001.webp'),
    (38, 'DRO002', 'DJI Air 3 Combo Fly More', 4, 1050.00, 1380.00, 3, 1, 'und', 'activo', 4, 8, 'public/images/productos/DRO002.webp'),
    (39, 'DRO003', 'DJI Mini 3 Drone Solo', 4, 480.00, 650.00, 4, 1, 'und', 'activo', 4, 14, 'public/images/productos/DRO003.webp'),
    (40, 'DRO004', 'DJI Avata 2 FPV Combo', 4, 750.00, 980.00, 3, 1, 'und', 'activo', 4, 10, 'public/images/productos/DRO004.webp'),
    (41, 'DRO005', 'Holy Stone HS720E 4K GPS Drone', 4, 120.00, 185.00, 8, 2, 'und', 'activo', 4, 35, 'public/images/productos/DRO005.webp'),
    (42, 'DRO006', 'Batería Inteligente DJI Mini 4 Pro', 4, 52.00, 82.00, 15, 5, 'und', 'activo', 4, 55, 'public/images/productos/DRO006.webp'),
    (43, 'DRO007', 'Control Remoto DJI RC2 con Pantalla', 4, 180.00, 250.00, 6, 2, 'und', 'activo', 4, 22, 'public/images/productos/DRO007.webp'),
    (44, 'DRO008', 'Kit de Carga Múltiple DJI Mini 4 Pro', 4, 65.00, 98.00, 8, 3, 'und', 'activo', 4, 28, 'public/images/productos/DRO008.webp'),
    (45, 'DRO009', 'Bolsa de Transporte Shoulder DJI', 4, 28.00, 45.00, 12, 4, 'und', 'activo', 4, 42, 'public/images/productos/DRO009.webp'),
    (46, 'DRO010', 'Protector de Hélices DJI Mini 4 Pro', 4, 8.00, 14.00, 25, 8, 'und', 'activo', 4, 88, 'public/images/productos/DRO010.webp'),
    (47, 'DRO011', 'Filtros ND DJI Mini 4 Pro Set x4', 4, 35.00, 55.00, 14, 4, 'und', 'activo', 4, 48, 'public/images/productos/DRO011.webp'),
    (48, 'DRO012', 'Potensic ATOM SE 4K GPS Drone', 4, 145.00, 215.00, 6, 2, 'und', 'activo', 4, 25, 'public/images/productos/DRO012.webp'),
    (49, 'SMT001', 'Samsung Galaxy S23 FE 256GB', 5, 380.00, 520.00, 6, 2, 'und', 'activo', 5, 22, 'public/images/productos/SMT001.webp'),
    (50, 'SMT002', 'Xiaomi 13T Pro 256GB', 5, 320.00, 440.00, 8, 3, 'und', 'activo', 5, 28, 'public/images/productos/SMT002.webp'),
    (51, 'SMT003', 'Cargador Inalámbrico 15W Qi MagSafe', 5, 18.00, 32.00, 30, 10, 'und', 'activo', 5, 148, 'public/images/productos/SMT003.webp'),
    (52, 'SMT004', 'Cargador Rápido 65W GaN USB-C', 5, 22.00, 38.00, 35, 12, 'und', 'activo', 5, 195, 'public/images/productos/SMT004.webp'),
    (53, 'SMT005', 'Power Bank Xiaomi 33W 20000mAh', 5, 28.00, 48.00, 25, 8, 'und', 'activo', 5, 165, 'public/images/productos/SMT005.webp'),
    (54, 'SMT006', 'Soporte Magnético para Auto Ventilación', 5, 10.00, 18.00, 45, 15, 'und', 'activo', 5, 280, 'public/images/productos/SMT006.webp'),
    (55, 'SMT007', 'Funda Protectora Samsung S23 Ultra', 5, 8.00, 14.00, 50, 15, 'und', 'activo', 5, 320, 'public/images/productos/SMT007.webp'),
    (56, 'SMT008', 'Vidrio Templado iPhone 15 Pro Max', 5, 5.00, 9.00, 60, 20, 'und', 'activo', 5, 380, 'public/images/productos/SMT008.webp'),
    (57, 'SMT009', 'Anillo de Luz LED para Celular 26cm', 5, 15.00, 28.00, 22, 7, 'und', 'activo', 5, 112, 'public/images/productos/SMT009.webp'),
    (58, 'SMT010', 'Pop Socket MagSafe Premium', 5, 8.00, 15.00, 40, 12, 'und', 'activo', 5, 225, 'public/images/productos/SMT010.webp'),
    (59, 'SMT011', 'Soporte Escritorio Ajustable para Celular', 5, 12.00, 22.00, 30, 10, 'und', 'activo', 5, 155, 'public/images/productos/SMT011.webp'),
    (60, 'SMT012', 'Funda Anti-Shock con Tapa iPhone 15', 5, 10.00, 18.00, 35, 10, 'und', 'activo', 5, 210, 'public/images/productos/SMT012.webp'),
    (61, 'COM001', 'Laptop Lenovo IdeaPad 5i Core i5 15.6"', 6, 480.00, 650.00, 5, 2, 'und', 'activo', 6, 18, 'public/images/productos/COM001.webp'),
    (62, 'COM002', 'Mouse Logitech MX Master 3S Inalámbrico', 6, 55.00, 85.00, 15, 5, 'und', 'activo', 6, 82, 'public/images/productos/COM002.webp'),
    (63, 'COM003', 'Teclado Mecánico Keychron K6 Hot Swap', 6, 78.00, 120.00, 10, 3, 'und', 'activo', 6, 55, 'public/images/productos/COM003.webp'),
    (64, 'COM004', 'Monitor LG 27" IPS 144Hz FHD', 6, 220.00, 320.00, 6, 2, 'und', 'activo', 6, 28, 'public/images/productos/COM004.webp'),
    (65, 'COM005', 'Webcam Logitech C920 HD Pro 1080p', 6, 65.00, 98.00, 10, 3, 'und', 'activo', 6, 48, 'public/images/productos/COM005.webp'),
    (66, 'COM006', 'SSD Externo Samsung T7 1TB USB 3.2', 6, 85.00, 132.00, 12, 4, 'und', 'activo', 6, 62, 'public/images/productos/COM006.webp'),
    (67, 'COM007', 'SSD Interno Kingston NV2 1TB NVMe', 6, 55.00, 82.00, 14, 4, 'und', 'activo', 6, 75, 'public/images/productos/COM007.webp'),
    (68, 'COM008', 'RAM DDR4 16GB 3200MHz Kingston Fury', 6, 42.00, 65.00, 18, 5, 'und', 'activo', 6, 88, 'public/images/productos/COM008.webp'),
    (69, 'COM009', 'Mousepad XXL RGB Redragon 900x400mm', 6, 18.00, 30.00, 22, 7, 'und', 'activo', 6, 115, 'public/images/productos/COM009.webp'),
    (70, 'COM010', 'Stand Ventilado para Laptop Ajustable', 6, 22.00, 38.00, 15, 5, 'und', 'activo', 6, 78, 'public/images/productos/COM010.webp'),
    (71, 'COM011', 'Tarjeta de Captura Elgato HD60 X', 6, 120.00, 178.00, 6, 2, 'und', 'activo', 6, 32, 'public/images/productos/COM011.webp'),
    (72, 'COM012', 'Hub USB-C 4K HDMI Anker 555 8 en 1', 6, 38.00, 60.00, 20, 6, 'und', 'activo', 6, 98, 'public/images/productos/COM012.webp'),
    (73, 'GAM001', 'Control PS5 DualSense Blanco', 7, 68.00, 105.00, 12, 4, 'und', 'activo', 7, 75, 'public/images/productos/GAM001.webp'),
    (74, 'GAM002', 'Control Xbox Series X Inalámbrico', 7, 58.00, 90.00, 14, 4, 'und', 'activo', 7, 82, 'public/images/productos/GAM002.webp'),
    (75, 'GAM003', 'Auriculares Razer BlackShark V2 Pro BT', 7, 110.00, 165.00, 8, 2, 'und', 'activo', 7, 45, 'public/images/productos/GAM003.webp'),
    (76, 'GAM004', 'Mousepad Gaming SteelSeries QcK XXL', 7, 22.00, 38.00, 18, 5, 'und', 'activo', 7, 98, 'public/images/productos/GAM004.webp'),
    (77, 'GAM005', 'Teclado Gaming Razer Huntsman Mini', 7, 85.00, 128.00, 10, 3, 'und', 'activo', 7, 55, 'public/images/productos/GAM005.webp'),
    (78, 'GAM006', 'Mouse Gaming Logitech G502 X Plus', 7, 52.00, 80.00, 14, 4, 'und', 'activo', 7, 88, 'public/images/productos/GAM006.webp'),
    (79, 'GAM007', 'Silla Gaming Secretlab Titan Evo Negro', 7, 185.00, 280.00, 4, 1, 'und', 'activo', 7, 18, 'public/images/productos/GAM007.webp'),
    (80, 'GAM008', 'Control Nintendo Switch Pro Controller', 7, 58.00, 88.00, 10, 3, 'und', 'activo', 7, 62, 'public/images/productos/GAM008.webp'),
    (81, 'GAM009', 'Headset Gaming JBL Quantum 600 BT', 7, 78.00, 118.00, 8, 2, 'und', 'activo', 7, 42, 'public/images/productos/GAM009.webp'),
    (82, 'GAM010', 'Gamepad PC EasySMX X10 Hall Effect', 7, 35.00, 55.00, 15, 4, 'und', 'activo', 7, 72, 'public/images/productos/GAM010.webp'),
    (83, 'GAM011', 'Cooling Pad RGB para Laptops Gaming', 7, 22.00, 38.00, 18, 5, 'und', 'activo', 7, 88, 'public/images/productos/GAM011.webp'),
    (84, 'GAM012', 'Reposa Muñecas Gel para Teclado', 7, 12.00, 20.00, 25, 8, 'und', 'activo', 7, 115, 'public/images/productos/GAM012.webp'),
    (85, 'RED001', 'Router WiFi 6 TP-Link Archer AX3000', 8, 65.00, 98.00, 10, 3, 'und', 'activo', 8, 52, 'public/images/productos/RED001.webp'),
    (86, 'RED002', 'Chromecast con Google TV 4K', 8, 48.00, 75.00, 14, 4, 'und', 'activo', 8, 78, 'public/images/productos/RED002.webp'),
    (87, 'RED003', 'Amazon Fire TV Stick 4K Max Gen2', 8, 45.00, 70.00, 12, 4, 'und', 'activo', 8, 65, 'public/images/productos/RED003.webp'),
    (88, 'RED004', 'Repetidor WiFi TP-Link RE705X AX3000', 8, 38.00, 60.00, 15, 5, 'und', 'activo', 8, 88, 'public/images/productos/RED004.webp'),
    (89, 'RED005', 'Switch TP-Link TL-SG108E 8 Puertos', 8, 28.00, 45.00, 12, 4, 'und', 'activo', 8, 62, 'public/images/productos/RED005.webp'),
    (90, 'RED006', 'Router Mesh TP-Link Deco XE75 Pack x2', 8, 145.00, 218.00, 6, 2, 'und', 'activo', 8, 28, 'public/images/productos/RED006.webp'),
    (91, 'RED007', 'Adaptador WiFi USB TP-Link Archer T3U', 8, 12.00, 20.00, 22, 7, 'und', 'activo', 8, 115, 'public/images/productos/RED007.webp'),
    (92, 'RED008', 'Cable Ethernet Cat7 10m Flat Ugreen', 8, 10.00, 17.00, 30, 10, 'und', 'activo', 8, 145, 'public/images/productos/RED008.webp'),
    (93, 'RED009', 'Raspberry Pi 4 Model B 4GB', 8, 65.00, 98.00, 8, 2, 'und', 'activo', 8, 35, 'public/images/productos/RED009.webp'),
    (94, 'RED010', 'Powerline Adapter TP-Link AV1000 x2', 8, 35.00, 55.00, 10, 3, 'und', 'activo', 8, 48, 'public/images/productos/RED010.webp'),
    (95, 'RED011', 'Antena WiFi Externa 9dBi RP-SMA', 8, 8.00, 14.00, 28, 8, 'und', 'activo', 8, 88, 'public/images/productos/RED011.webp'),
    (96, 'RED012', 'Access Point TP-Link EAP225 AC1350', 8, 45.00, 70.00, 8, 2, 'und', 'activo', 8, 42, 'public/images/productos/RED012.webp');
