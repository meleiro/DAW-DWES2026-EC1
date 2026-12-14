<div class="acciones paginacion">
    <span><?= e($datos['total']) ?> registros · página <?= e($datos['pagina']) ?> de <?= e($datos['paginas']) ?></span>
    <?php if ($datos['pagina'] > 1): ?><a href="<?= e(url('articulos',array_merge($f,['pagina'=>$datos['pagina']-1]))) ?>">Anterior</a><?php endif; ?>
    <?php if ($datos['pagina'] < $datos['paginas']): ?><a href="<?= e(url('articulos',array_merge($f,['pagina'=>$datos['pagina']+1]))) ?>">Siguiente</a><?php endif; ?>
</div>
