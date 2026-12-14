<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> · El Compás</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<a class="salto" href="#contenido">Saltar al contenido</a>
<header>
    <div class="marca"><span class="sello">EC</span><div><strong>Papelería El Compás</strong><small>Panel de gestión · proyecto de aula</small></div></div>
    <nav aria-label="Menú principal">
        <?php foreach (['inicio'=>'Inicio','conexion'=>'Conexión','familias'=>'Familias','articulos'=>'Artículos','clientes'=>'Clientes','reservas'=>'Reservas','informe'=>'Informe','importar'=>'CSV'] as $ruta=>$nombre): ?>
            <a href="<?= e(url($ruta)) ?>"><?= e($nombre) ?></a>
        <?php endforeach; ?>
    </nav>
</header>
<main id="contenido">
    <p class="etiqueta">PHP + PostgreSQL / versión base</p>
    <h1><?= e($titulo) ?></h1>
    <?php if (isset($_SESSION['flash'])): ?>
        <p class="aviso" role="status"><?= e($_SESSION['flash']) ?></p>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
    <?php require __DIR__ . '/' . $archivo . '.php'; ?>
</main>
<footer>Docente: José Manuel Villar Ferradal · Desarrollo web en entorno servidor</footer>
</body>
</html>
