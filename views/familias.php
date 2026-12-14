<p>Familias disponibles para clasificar el catálogo.</p>
<table><thead><tr><th>ID</th><th>Nombre</th></tr></thead><tbody>
<?php foreach ($familias as $familia): ?>
    <tr><td><?= e($familia['id']) ?></td><td><?= e($familia['nombre']) ?></td></tr>
<?php endforeach; ?>
</tbody></table>
