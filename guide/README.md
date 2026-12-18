# Cliente PHP de Timci: empiece aquí

Esta guía es para un programador PHP que tiene que integrar un sistema (un ERP, una app de facturación, un script) con Timci. Después de leer las tres primeras páginas, usted puede iniciar sesión, leer datos y escribirlos de forma segura.

## Orden de lectura

| N.º | Página | Qué aprende | Tiempo |
|---|---|---|---|
| 1 | [Primera llamada](01-primera-llamada.md) | Instalar, iniciar sesión, hacer un primer pedido y leer la respuesta | 10 min |
| 2 | [Autenticación](02-autenticacion.md) | Cómo obtener su usuario, los tokens, cuánto duran y cómo renovarlos sin quedar bloqueado | 10 min |
| 3 | [Convenciones](03-convenciones.md) | Cómo escribir los pedidos: argumentos con nombre, modelos, importes, fechas, listados, archivos | 15 min |
| 4 | [Idempotencia](04-idempotencia.md) | El `Idempotency-Key` que toda escritura necesita, y cómo reintentar sin duplicar | 10 min |
| 5 | [Errores](05-errores.md) | Qué responde la API cuando algo anda mal y qué hacer en cada caso | 10 min |
| 6 | [Recetas](06-recetas.md) | Paso a paso: clientes, ventas, cobros e imputaciones, cuentas corrientes, documentos | según necesite |
| 7 | [Referencia](07-referencia.md) | Qué clase y qué método hace cada tarea, y dónde está documentado cada uno | según necesite |

Las páginas 1 a 5 son la base. La página 6 es donde consulta cuando construye cada funcionalidad.

## Ejemplos que se pueden ejecutar

La carpeta [`examples/`](../examples) tiene un script por tarea. Cada uno está completo y se ejecuta tal cual:

```bash
export TIMCI_EMAIL=erp@ejemplo.com
export TIMCI_PASSWORD='su-contraseña'
php examples/01-primera-llamada.php
```

| Script | Qué hace |
|---|---|
| `01-primera-llamada.php` | Inicia sesión, encuentra su organización y lista clientes |
| `02-crear-cliente.php` | Crea un cliente (buscando los ids que necesita) |
| `03-venta.php` | Crea una venta como borrador, la registra y la vuelve a leer |
| `04-cobro.php` | Le pregunta a la API cómo se imputaría un pago, lo guarda y lo registra |
| `05-cuenta-corriente.php` | Saldo, movimientos y estado de cuenta en PDF de un cliente |
| `06-errores-y-reintentos.php` | Lee un error y reintenta una escritura de forma segura |

Cuidado: los scripts que crean cosas (02, 03, 04 y 06) las crean de verdad en la cuenta con la que inicia sesión. Pruébelos primero con la cuenta de prueba que le dio Timci.

## Las cinco ideas detrás de la API

1. **Organización (tenant).** Todo lo que lee o escribe pertenece a una organización. La mayoría de las operaciones reciben su id como `tenant_id`.
2. **Cliente y cuenta corriente.** Cada cliente tiene una *cuenta corriente* por moneda: lo que usted facturó menos lo que el cliente pagó. Un saldo positivo es lo que le debe.
3. **Cuatro tipos de documento comercial.** Una **venta** (usted factura), un **débito** (un cargo adicional), un **crédito** (un descuento o devolución a favor del cliente) y un **cobro** (el cliente paga).
4. **Borrador, registrado, anulado.** Un documento empieza como **borrador**, que todavía puede cambiar o borrar. **Registrarlo** lo oficializa: recibe su número, el saldo se mueve y Timci emite su documento. Un documento registrado no se edita; se **anula**, lo que deja un asiento inverso.
5. **Imputación.** Un cobro (o un crédito) dice qué ventas y débitos abiertos paga. Eso decide cuáles se cancelan y cuáles quedan con saldo.

## Palabras que va a encontrar

| Palabra | Significado |
|---|---|
| Usuario de sistema | El correo y la contraseña que Timci creó para su integración. |
| Tenant / organización / entidad | Su empresa dentro de Timci. El id de la organización es el que pasa como `tenant_id`, y es también el `entity_id` de sus propios datos. |
| Lista de precios, ítem vendible | Su catálogo: los productos o servicios que vende y sus precios. |
| Política monetaria | La regla de intereses o descuentos para un documento que se paga tarde o antes de tiempo. |
| Opción de cobro | Una forma en que un cliente le paga (transferencia bancaria, cheque...), configurada en su organización. |
| Permiso | Lo que un rol puede hacer (por ejemplo `sales.register`). Si su usuario no lo tiene, la respuesta es `403`. |

## Si algo no funciona

1. Lea el estado y el `code` del error ([Errores](05-errores.md)): dicen si el problema es el token, los permisos o el pedido.
2. Mire la página de la operación en [`docs/Api`](../docs/Api): lista cada parámetro y qué responde.
3. Compárelo con el script correspondiente de [`examples/`](../examples).
