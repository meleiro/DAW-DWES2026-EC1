<p>Unidades e importes de reservas no canceladas, incluidas las pendientes. No es un informe de cobros.</p>
<table><thead><tr><th>Familia</th><th>Unidades</th><th>Importe</th></tr></thead><tbody>
<?php foreach ($filas as $f): ?>
    <tr><td><?= e($f['nombre']) ?></td><td><?= e($f['unidades']) ?></td><td><?= e(euros($f['importe'])) ?></td></tr>
<?php endforeach; ?>
</tbody></table>
