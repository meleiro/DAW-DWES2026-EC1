<p><a class="boton" href="<?= e(url('cliente_form')) ?>">Nuevo cliente</a></p>
<div class="tabla"><table><thead><tr><th>Nombre</th><th>Apellidos</th><th>Email</th><th>Teléfono</th><th>Acciones</th></tr></thead><tbody>
<?php foreach ($clientes as $c): ?>
    <tr><td><?= e($c['nombre']) ?></td><td><?= e($c['apellidos']) ?></td><td><?= e($c['email']) ?></td><td><?= e($c['telefono']) ?></td><td><a href="<?= e(url('cliente_form',['id'=>$c['id']])) ?>">Editar</a></td></tr>
<?php endforeach; ?>
<?php if (!$clientes): ?><tr><td colspan="5">No hay clientes.</td></tr><?php endif; ?>
</tbody></table></div>
