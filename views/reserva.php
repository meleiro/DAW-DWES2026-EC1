<dl><dt>Reserva</dt><dd>#<?= e($reserva['id']) ?></dd><dt>Cliente</dt><dd><?= e($reserva['nombre'].' '.$reserva['apellidos']) ?></dd><dt>Estado</dt><dd><?= e($reserva['estado']) ?></dd><dt>Total</dt><dd><?= e(euros($reserva['total'])) ?></dd></dl>
<div class="tabla"><table><thead><tr><th>Referencia</th><th>Artículo</th><th>Cantidad</th><th>Precio histórico</th><th>Importe</th></tr></thead><tbody>
<?php foreach ($lineas as $l): ?>
    <tr><td><?= e($l['referencia']) ?></td><td><?= e($l['nombre']) ?></td><td><?= e($l['cantidad']) ?></td><td><?= e(euros($l['precio_unitario'])) ?></td><td><?= e(euros(decimal(centimos((string)$l['precio_unitario'])*(int)$l['cantidad']))) ?></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php $siguientes = ReservaService::TRANSICIONES[$reserva['estado']] ?? []; ?>
<?php if ($siguientes): ?>
    <form method="post" action="<?= e(url('reserva_estado')) ?>" class="formulario">
        <?= csrf() ?><input type="hidden" name="id" value="<?= e($reserva['id']) ?>">
        <label>Nuevo estado<select name="estado">
            <?php foreach ($siguientes as $s): ?><option><?= e($s) ?></option><?php endforeach; ?>
        </select></label><button>Aplicar cambio</button>
    </form>
<?php else: ?><p class="aviso">Estado final. No se admiten más cambios.</p><?php endif; ?>
<p><a href="<?= e(url('reservas')) ?>">Volver a reservas</a></p>
