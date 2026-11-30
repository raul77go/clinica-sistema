# CLAUDE.md

## Proyecto
Sistema de Gestión de Citas Médicas para una clínica privada.
Stack: Laravel 12, Blade, Tailwind CSS, Alpine.js, MySQL, Spatie Laravel-Permission, Heroicons.
Roles: administrador, recepcionista, médico, farmacéutico, paciente.
Idioma del código visible al usuario (textos, mensajes, comentarios): español.

## Objetivo de la tarea
Aplicar el **patrón Observer** usando Model Observers de Laravel, para que los avisos y la auditoría se disparen solos cuando un modelo cambia, sin que los controladores lo programen.

## Alcance (solo esto)
1. **Cita confirmada → paciente.** Cuando `estado` de una `Cita` cambia a confirmada, notificar al paciente.
2. **Cita nueva → médico.** Cuando se crea una `Cita`, notificar al médico asignado. Si la cita se cancela, también notificarle.
3. **Stock bajo → farmacéutico.** Cuando el `stock` de un `Medicamento` baja y cruza `stock_minimo` hacia abajo, notificar a todos los usuarios con rol farmacéutico. Avisar una sola vez por cruce, no en cada cambio.
4. **Auditoría automática.** Mover a observers el registro de auditoría de crear, actualizar y eliminar en `Cita` y `Medicamento`.
5. **Campanita** en el encabezado del layout, con contador de no leídas, lista de las últimas y acción para marcar como leídas.

Fuera de alcance: correo, SMS, WhatsApp, recordatorios por tiempo, `PagoObserver`, y cualquier refactor no relacionado.

## Cómo trabajar
- Antes de escribir código, inspeccionar los archivos reales (`Cita`, `Medicamento`, `User`, `Auditoria`, controladores, layout, rutas). No asumir nombres de campos, relaciones ni roles.
- Confirmar los nombres exactos de los roles en Spatie y los valores exactos del campo `estado` de las citas.
- Reutilizar `Auditoria::registrar(accion, modulo, descripcion)` tal como existe. No cambiar su firma.
- Cambios mínimos: archivos nuevos para observers y notificaciones; editar los existentes solo donde sea necesario.
- Respetar el diseño actual (clases Tailwind, `x-heroicon-*`, Alpine, paleta clinic-blue). No inventar estilos nuevos.
- No tocar migraciones ya existentes. Solo agregar la de `notifications`.

## Reglas técnicas del patrón
- Registrar observers con `#[ObservedBy([...])]` en el modelo.
- Observers: `CitaObserver`, `MedicamentoObserver`. Notificaciones: `CitaConfirmada`, `NuevaCitaAgendada`, `CitaCancelada`, `StockBajo`.
- Canal de notificación: solo `database`.
- Los observers implementan `ShouldHandleEventsAfterCommit` para no avisar si una transacción se revierte.
- Detectar cambios con `wasChanged()` y `getOriginal()`. Para el stock, avisar solo si pasó de `> stock_minimo` a `<= stock_minimo`.
- Antes de notificar, verificar que el destinatario exista (paciente sin cuenta web, médico sin usuario). Si no existe, omitir sin error.
- Los observers NO se activan con `where(...)->update()`, `decrement()` o `increment()` sobre consultas. Buscar esos usos en `DespachoController`, `CompraController` y donde se cambie el estado de citas, y convertirlos a modificación sobre la instancia del modelo + `save()`.
- Al mover auditoría a un observer, eliminar la llamada manual equivalente en el controlador para no duplicar. Dejar en el controlador la auditoría con contexto de negocio (por ejemplo, el resumen de una compra con proveedor y total).

## Orden de trabajo
1. Crear rama `feature/observers`.
2. Inspeccionar y listar los archivos que se van a tocar.
3. Migración de `notifications` (`php artisan notifications:table`).
4. `MedicamentoObserver` + `StockBajo`.
5. `CitaObserver` + notificaciones de cita.
6. Convertir actualizaciones masivas a instancia + `save()` donde corresponda.
7. Campanita en el layout y ruta para marcar como leídas (dentro del grupo `auth`, disponible para todos los roles).
8. Retirar auditorías manuales duplicadas.
9. Probar y reportar.

## Verificación
Ejecutar los tests existentes si los hay. Verificar manualmente:
- Confirmar una cita → el paciente recibe 1 aviso.
- Crear una cita → el médico recibe 1 aviso.
- Cancelar una cita → el médico recibe 1 aviso.
- Despachar o ajustar para cruzar el stock mínimo → los farmacéuticos reciben 1 aviso; si sigue bajando, no se repite.
- Una compra que falla y se revierte → no genera aviso.
- Crear, editar o borrar una cita o un medicamento → una sola fila en auditoría.
- Marcar como leídas → el contador vuelve a 0.

## Git
- Commits pequeños con Conventional Commits (`feat:`, `fix:`, `refactor:`). Un commit por paso del orden de trabajo.
- No hacer commit en `main` ni `develop`. No ejecutar `git push` ni migraciones destructivas sin confirmación.

## Al terminar
Responder con una lista corta: archivos creados, archivos modificados, auditorías manuales retiradas y cualquier actualización masiva encontrada. Si algo del panel de farmacia parece incorrecto (por ejemplo, "Próximos a vencer" mostrando fechas ya pasadas), solo reportarlo; no corregirlo sin que se pida.
