## DATA.sql Actualizado! lleno de productos, proveedores y categorias

# ElectroShop POS — Credenciales

**Administrador** — admin@admin.com / admin123
Acceso total a todas las secciones del sistema.

**Cajero/a** — cajero@cajero.com / contraseña123
Dashboard, POS, Corte de Caja, ver Productos/Inventario/Categorías, Clientes, Devoluciones, ver Historial Ventas, Cotizaciones.

**Supervisor/a** — supervisor@supervisor.com / contraseña123
Todo excepto Roles y Permisos. Configuración solo lectura.

**Operativo** — operativo@operativo.com / contraseña123
Dashboard, ver Productos/Categorías/Proveedores, Inventario, Órdenes de Compra, ver Devoluciones.

**Contabilidad** — contabilidad@contabilidad.com / contraseña123
Dashboard, Corte de Caja, ver todo excepto POS y Roles. Pendientes con edición.

## COSAS POR ANALIZAR <br>
- Primeramente la app no es *responsiva* del todo, necesitas verificar bien que cuando estamos en modo movil, al abrir el menu el boton no **despliega** el menu de diferentes opciones.
- Otro punto sinceramente no lo he analizado, *PERO* al crear algo ya sea un producto, proveedor, categoria o demas. Estos se cargan lento, no se si ya corregiste pero eso del **JSON** no debería estar en la base de datos es como si fuera una consulta extensa es *LENTO*, lo que pasa es que cuando implementamos **JSON** o **AJAX** que viene a ser lo mismo el objetivo es que las consultas y demas se reflejen de manera **RAPIDA** en la app, no al contrario, necesitas hacer una *refactorización* importante ahi para que funcione bien.
- No se puede **EDITAR** ni **VER** un proveedor ya creado.
- Intenté **ELIMINAR** un producto ya creado pero no me deja directamente eliminar por alguna razón, dice **producto eliminado** pero el producto sigue ahi, el como yo hice este proceso: (*Cree el proveedor, cree la categoria, cree el producto y llené todos los campos, se creó correctamente, luego de ello fue a public/images/producto/ y elimine la imagen del producto manualmente, LUEGO intenté eliminar el producto desde la app y directamente no me deja eliminar el producto*). Te cuento lo que yo hice por si llega a perjudicar en la eliminación del producto el como yo lo hice.
- Verifica como se ve la **paginación** en el prototipo en cuanto a moviles, y comparalo con la AppCompleta, notarás que se ve muy distinto, quiero que corrijas eso, recalco nuevamente el paginado debe cargar el BACKEND, la generacion de paginas, el de reciente, mas antiguo, filtros de categoria y demas, incluso el buscador. Y ten en cuenta que si son 5 a 9 paginas se vera bien en PC, pero en moviles se veran acoplados 1,2,3,4,5,6,7,8,9 paginas y se verá deforme, necesitas hacer que se vea <Anterior> 1,2,3..9 <Sgte>.
- Ese filtro de **reciente**/**antiguo** incluso eso lo debe cargar el backend osea la *logica de negocio* en este caso uno o mas procedimientos almacenados.<br>

## PROXIMO A REVISAR
- Luego de esas correcciones revisaré si los roles funcionan correctamente con cada una de las **secciones** que ya implementaste. Puedes revisarlo  o esperar a que yo te indique si falla o no.
