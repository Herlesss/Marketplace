# Anexo A. Tabla de Avance del Módulo del Cliente (Hito 2)

| Funcionalidad del módulo | Estado | Commit o pull request | Observaciones |
| :--- | :--- | :--- | :--- |
| Listado real de productos artesanales con filtros (categoría y región) | Completada | PR #2 (feature/modulo-cliente) | Conectado al modelo Producto y tabla productos en BD |
| Registro de pedido del comprador con validación y descuento de stock | Completada | PR #2 (feature/modulo-cliente) | Inserta en tabla pedidos y actualiza stock real |
| Historial de pedidos realizados por el cliente autenticado | Completada | PR #2 (feature/modulo-cliente) | Consulta filtrada por comprador_id en modelo Pedido |
| Protección de acceso exclusivo al módulo del cliente (rol comprador) | Completada | PR #1 / PR #2 | Middleware role:comprador bloquea con HTTP 403 |
| Simulación de pasarela de pagos en línea | En progreso | Pendiente | Programado para integración posterior |
| Calificaciones y reseñas de productos comprados | Pendiente | Pendiente | Planificado para el cierre del proyecto |
