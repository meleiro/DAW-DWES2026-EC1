<p class="intro">Gestiona el catálogo de una papelería, sus clientes y las reservas de material para recoger en tienda.</p>
<p class="aviso">Esta versión contiene ejercicios pendientes. La portada funciona sin base de datos. Sigue README.md y completa EJ01 para conectar.</p>
<div class="tarjetas">
    <?php foreach ([
        ['conexion','01','Conexión','Configura PDO y comprueba la base.'],
        ['familias','02','Familias','Consulta las familias de artículos.'],
        ['articulos','03–05','Catálogo','Filtra, pagina, crea, edita y desactiva artículos.'],
        ['clientes','02 / 06','Clientes','Lista, registra y edita fichas.'],
        ['reservas','07–08','Reservas','Gestiona existencias y estados.'],
        ['informe','09','Informe','Agrupa unidades e importes por familia.'],
        ['importar','10','CSV','Importa clientes con recuperación de errores.'],
    ] as [$ruta,$numero,$nombre,$descripcion]): ?>
        <a class="tarjeta" href="<?= e(url($ruta)) ?>">
            <span class="etiqueta">EJ <?= e($numero) ?></span>
            <h2><?= e($nombre) ?></h2><p><?= e($descripcion) ?></p>
        </a>
    <?php endforeach; ?>
</div>
