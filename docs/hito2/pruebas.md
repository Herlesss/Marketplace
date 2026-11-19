# Anexo B. Casos de Prueba Manuales (Hito 2)

| N.º | Caso de prueba | Pasos | Resultado esperado / obtenido | Estado |
| :--- | :--- | :--- | :--- | :--- |
| 1 | Registrar pedido con dirección vacía | Dejar el campo Dirección de Envío vacío y presionar Confirmar | Esperado: Muestra error de validación. Obtenido: Alerta "La dirección de envío es obligatoria." | Aprobado |
| 2 | Solicitar cantidad superior al stock disponible | Elegir Retablo Ayacuchano (stock 6), ingresar cantidad 20 y enviar | Esperado: Rechaza pedido indicando stock límite. Obtenido: Bloquea registro y muestra stock disponible | Aprobado |
| 3 | Filtrar catálogo por región geográfica | Ir a Catálogo Artesanal, elegir región Huánuco y presionar Filtrar | Esperado: Lista únicamente productos de Huánuco. Obtenido: Muestra Vasija Ceremonial de Kotosh | Aprobado |
| 4 | Registrar un pedido válido de extremo a extremo | Seleccionar Vasija Ceremonial, cantidad 2, dirección válida y guardar | Esperado: Guarda en tabla pedidos, resta 2 al stock y muestra mensaje de éxito. Obtenido: Registro guardado en BD y visible en Mis Pedidos | Aprobado |
| 5 | Acceso de artesano a ruta privada del cliente | Iniciar sesión como artesano@udh.edu.pe y escribir /comprador/catalogo | Esperado: Bloqueo de acceso (HTTP 403). Obtenido: Muestra pantalla 403 Acceso denegado | Aprobado |
| 6 | Acceso de invitado al formulario de pedidos | Sin iniciar sesión, abrir /comprador/pedidos/crear en el navegador | Esperado: Redirección automática al login. Obtenido: Redirige a /login | Aprobado |
