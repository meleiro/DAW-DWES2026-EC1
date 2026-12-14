<p>CSV UTF-8 separado por punto y coma. Cabecera exacta: <code>nombre;apellidos;email;telefono</code>. Tamaño máximo: 1 MiB.</p>
<form method="post" enctype="multipart/form-data" action="<?= e(url('importar')) ?>" class="formulario">
    <?= csrf() ?><input type="hidden" name="MAX_FILE_SIZE" value="1048576">
    <label>Archivo CSV<input type="file" name="csv" accept=".csv,text/csv" required></label>
    <button>Importar clientes</button>
</form>
<?php if ($resultado !== null): ?>
    <h2>Resultado</h2><p>Aceptadas: <?= e($resultado['aceptadas']) ?> · Rechazadas: <?= e($resultado['rechazadas']) ?></p>
    <?php if ($resultado['errores']): ?>
        <table><thead><tr><th>Registro</th><th>Motivo</th></tr></thead><tbody>
        <?php foreach ($resultado['errores'] as $error): ?><tr><td><?= e($error['registro']) ?></td><td><?= e($error['motivo']) ?></td></tr><?php endforeach; ?>
        </tbody></table>
    <?php endif; ?>
<?php endif; ?>
