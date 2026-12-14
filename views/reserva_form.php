<p>Selecciona entre uno y tres artículos. Deja ambos campos vacíos en las filas que no utilices.</p>
<form method="post" action="<?= e(url('reserva_form')) ?>" class="formulario">
    <?= csrf() ?>
    <label>Cliente<select name="cliente_id" required><option value="">Selecciona</option>
        <?php foreach ($clientes as $c): ?><option value="<?= e($c['id']) ?>"><?= e($c['nombre'].' '.$c['apellidos']) ?></option><?php endforeach; ?>
    </select></label>
    <?php for ($i=0; $i<3; $i++): ?>
        <fieldset><legend>Línea <?= $i+1 ?></legend>
            <label>Artículo<select name="lineas[<?= $i ?>][articulo_id]"><option value="">Sin artículo</option>
                <?php foreach ($articulos as $a): ?>
                    <option value="<?= e($a['id']) ?>"><?= e($a['referencia'].' · '.$a['nombre'].' · '.euros($a['precio']).' · stock '.$a['stock']) ?></option>
                <?php endforeach; ?>
            </select></label>
            <label>Cantidad<input type="number" min="1" max="1000" name="lineas[<?= $i ?>][cantidad]"></label>
        </fieldset>
    <?php endfor; ?>
    <div class="acciones"><button>Crear reserva</button><a href="<?= e(url('reservas')) ?>">Cancelar</a></div>
</form>
