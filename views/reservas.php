<p><a class="boton" href="<?= e(url('reserva_form')) ?>">Nueva reserva</a></p>
<div class="tabla"><table><thead><tr><th>ID</th><th>Fecha</th><th>Cliente</th><th>Estado</th><th>Total</th><th>Detalle</th></tr></thead><tbody>
<?php foreach ($reservas as $r): ?>
    <tr><td><?= e($r['id']) ?></td><td><?= e($r['fecha']) ?></td><td><?= e($r['nombre'].' '.$r['apellidos']) ?></td><td><?= e($r['estado']) ?></td><td><?= e(euros($r['total'])) ?></td><td><a href="<?= e(url('reserva',['id'=>$r['id']])) ?>">Ver</a></td></tr>
<?php endforeach; ?>
<?php if (!$reservas): ?><tr><td colspan="6">Todavía no hay reservas.</td></tr><?php endif; ?>
</tbody></table></div>
