<form method="post" action="<?= e(url('cliente_form',$id===null?[]:['id'=>$id])) ?>" class="formulario">
    <?= csrf() ?>
    <label>Nombre<input name="nombre" maxlength="100" required value="<?= e($cliente['nombre']) ?>"></label>
    <label>Apellidos<input name="apellidos" maxlength="120" required value="<?= e($cliente['apellidos']) ?>"></label>
    <label>Correo electrónico<input type="email" name="email" maxlength="150" required value="<?= e($cliente['email']) ?>"></label>
    <label>Teléfono<input type="tel" name="telefono" maxlength="20" value="<?= e($cliente['telefono']) ?>"></label>
    <div class="acciones"><button>Guardar cliente</button><a href="<?= e(url('clientes')) ?>">Cancelar</a></div>
</form>
