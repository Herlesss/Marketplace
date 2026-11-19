# Anexo C. Bitácora de Desarrollo (Hito 2)

| Fecha | Actividad realizada | Tiempo | Dificultades y solución |
| :--- | :--- | :--- | :--- |
| 06/11/2026 | Creación de rama feature/modulo-cliente y migraciones de tablas | 2 h | Orden de claves foráneas entre categorias, tiendas, productos y pedidos resuelto |
| 07/11/2026 | Desarrollo de modelos Categoria, Tienda, Producto y Pedido | 3 h | Separación de las consultas Eloquent fuera del controlador para respetar MVC |
| 08/11/2026 | Actualización de DatabaseSeeder con productos artesanales de prueba | 1.5 h | Ejecución de php artisan migrate:fresh --seed verificada sin errores |
| 09/11/2026 | Implementación de catálogo real con filtros en CompradorController | 3 h | Uso de $request->filled() para permitir filtros opcionales sin devolver tabla vacía |
| 10/11/2026 | Formulario de registro de pedidos, validación de stock y vistas Blade | 3.5 h | Se agregó verificación de stock antes de guardar para evitar valores negativos |
| 11/11/2026 | Ejecución de 6 casos de prueba, capturas, video y Pull Request a main | 2.5 h | Verificación de ejecución en clon limpio y enlace público del video en incógnito |
