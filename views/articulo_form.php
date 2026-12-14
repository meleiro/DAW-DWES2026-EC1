<form method="post" action="<?= e(url('articulo_form',$id===null?[]:['id'=>$id])) ?>" class="formulario">
    <?= csrf() ?>
    <label>Referencia<input name="referencia" maxlength="20" required value="<?= e($articulo['referencia']) ?>"></label>
    <label>Nombre<input name="nombre" maxlength="120" required value="<?= e($articulo['nombre']) ?>"></label>
    <label>Familia<select name="familia_id" required><option value="">Selecciona</option>
        <?php foreach ($familias as $familia): ?>
            <option value="<?= e($familia['id']) ?>" <?= (string)$articulo['familia_id']===(string)$familia['id']?'selected':'' ?>><?= e($familia['nombre']) ?></option>
        <?php endforeach; ?>
    </select></label>
    <label>Precio (€)<input name="precio" inputmode="decimal" required value="<?= e($articulo['precio']) ?>"></label>
    <label>Stock<input type="number" name="stock" min="0" max="1000000" required value="<?= e($articulo['stock']) ?>"></label>
    <label class="check"><input type="checkbox" name="activo" value="1" <?= booleano($articulo['activo'])?'checked':'' ?>> Activo</label>
    <div class="acciones"><button>Guardar artículo</button><a href="<?= e(url('articulos')) ?>">Cancelar</a></div>
</form>
