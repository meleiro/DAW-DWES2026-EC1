<form method="get" class="filtros">
    <input type="hidden" name="r" value="articulos">
    <label>Buscar por nombre o referencia<input name="q" value="<?= e($f['q']) ?>"></label>
    <label>Familia<select name="familia"><option value="">Todas</option>
        <?php foreach ($familias as $familia): ?>
            <option value="<?= e($familia['id']) ?>" <?= (string)$f['familia']===(string)$familia['id']?'selected':'' ?>><?= e($familia['nombre']) ?></option>
        <?php endforeach; ?>
    </select></label>
    <label>Estado<select name="activo">
        <?php foreach ([''=>'Todos','1'=>'Activos','0'=>'Inactivos'] as $v=>$t): ?>
            <option value="<?= e($v) ?>" <?= (string)$f['activo']===(string)$v?'selected':'' ?>><?= e($t) ?></option>
        <?php endforeach; ?>
    </select></label>
    <label>Orden<select name="orden">
        <?php foreach (['nombre','precio','stock','referencia'] as $v): ?>
            <option <?= $f['orden']===$v?'selected':'' ?>><?= e($v) ?></option>
        <?php endforeach; ?>
    </select></label>
    <label>Dirección<select name="dir"><option value="asc" <?= $f['dir']==='asc'?'selected':'' ?>>Ascendente</option><option value="desc" <?= $f['dir']==='desc'?'selected':'' ?>>Descendente</option></select></label>
    <div class="acciones"><button>Filtrar</button><a href="<?= e(url('articulos')) ?>">Limpiar</a></div>
</form>
<p><a class="boton" href="<?= e(url('articulo_form')) ?>">Nuevo artículo</a></p>
<div class="tabla"><table><thead><tr><th>Referencia</th><th>Nombre</th><th>Familia</th><th>Precio</th><th>Stock</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
<?php foreach ($datos['filas'] as $a): ?>
    <tr><td><?= e($a['referencia']) ?></td><td><?= e($a['nombre']) ?></td><td><?= e($a['familia']) ?></td><td><?= e(euros($a['precio'])) ?></td><td><?= e($a['stock']) ?></td><td><?= booleano($a['activo'])?'Activo':'Inactivo' ?></td><td>
        <a href="<?= e(url('articulo_form',['id'=>$a['id']])) ?>">Editar</a>
        <?php if (booleano($a['activo'])): ?>
            <form method="post" action="<?= e(url('articulo_baja')) ?>" class="inline">
                <?= csrf() ?><input type="hidden" name="id" value="<?= e($a['id']) ?>"><button class="secundario">Desactivar</button>
            </form>
        <?php endif; ?>
    </td></tr>
<?php endforeach; ?>
<?php if (!$datos['filas']): ?><tr><td colspan="7">No hay resultados.</td></tr><?php endif; ?>
</tbody></table></div>
<?php require __DIR__ . '/paginacion.php'; ?>
