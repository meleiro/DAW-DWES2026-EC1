<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';

// Controlador frontal: cada ruta elige los datos y la vista.
try {
    $r = texto($_GET, 'r') ?: 'inicio';
    $post = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
    switch ($r) {
        case 'inicio':
            vista('inicio', ['titulo'=>'Panel de gestión']);
            break;
        case 'conexion':
            $info = bd()->query('SELECT current_database() AS base, current_user AS usuario')->fetch();
            vista('conexion', compact('info') + ['titulo'=>'Conexión PostgreSQL']);
            break;
        case 'familias':
            $familias = (new FamiliaRepository(bd()))->todos();
            vista('familias', compact('familias') + ['titulo'=>'Familias']);
            break;
        case 'articulos':
            $f = filtrosArticulos($_GET);
            $datos = (new ArticuloRepository(bd()))->listar($f);
            $familias = (new FamiliaRepository(bd()))->todos();
            vista('articulos', compact('f','datos','familias') + ['titulo'=>'Catálogo de artículos']);
            break;
        case 'articulo_form':
            $id = isset($_GET['id']) ? entero($_GET['id']) : null;
            $repo = new ArticuloRepository(bd());
            $articulo = $id === null ? ['referencia'=>'','nombre'=>'','familia_id'=>'','precio'=>'','stock'=>0,'activo'=>true] : $repo->buscar($id);
            if ($articulo === null) throw new NoEncontrado('Artículo inexistente.');
            if ($post) {
                exigirPost();
                $repo->guardar($id, validarArticulo($_POST));
                flash('Artículo guardado.');
                redirigir('articulos');
            }
            $familias = (new FamiliaRepository(bd()))->todos();
            vista('articulo_form', compact('id','articulo','familias') + ['titulo'=>$id===null?'Nuevo artículo':'Editar artículo']);
            break;
        case 'articulo_baja':
            exigirPost();
            if (!(new ArticuloRepository(bd()))->desactivar(entero($_POST['id'] ?? ''))) throw new NoEncontrado('Artículo inexistente.');
            flash('Artículo desactivado.');
            redirigir('articulos');
        case 'clientes':
            $clientes = (new ClienteRepository(bd()))->todos();
            vista('clientes', compact('clientes') + ['titulo'=>'Clientes']);
            break;
        case 'cliente_form':
            $id = isset($_GET['id']) ? entero($_GET['id']) : null;
            $repo = new ClienteRepository(bd());
            $cliente = $id === null ? ['nombre'=>'','apellidos'=>'','email'=>'','telefono'=>''] : $repo->buscar($id);
            if ($cliente === null) throw new NoEncontrado('Cliente inexistente.');
            if ($post) {
                exigirPost();
                $repo->guardar($id, validarCliente($_POST));
                flash('Cliente guardado.');
                redirigir('clientes');
            }
            vista('cliente_form', compact('id','cliente') + ['titulo'=>$id===null?'Nuevo cliente':'Editar cliente']);
            break;
        case 'reservas':
            $reservas = (new ReservaService(bd()))->listar();
            vista('reservas', compact('reservas') + ['titulo'=>'Reservas']);
            break;
        case 'reserva_form':
            if ($post) {
                exigirPost();
                $cliente = entero($_POST['cliente_id'] ?? '');
                $lineas = $_POST['lineas'] ?? [];
                if (!is_array($lineas)) throw new ErrorValidacion('Formato de líneas incorrecto.');
                $id = (new ReservaService(bd()))->crear($cliente, $lineas);
                flash('Reserva registrada y stock descontado.');
                redirigir('reserva', ['id'=>$id]);
            }
            $clientes = (new ClienteRepository(bd()))->todos();
            $articulos = (new ArticuloRepository(bd()))->disponibles();
            vista('reserva_form', compact('clientes','articulos') + ['titulo'=>'Nueva reserva']);
            break;
        case 'reserva':
            $detalle = (new ReservaService(bd()))->detalle(entero($_GET['id'] ?? ''));
            if ($detalle === null) throw new NoEncontrado('Reserva inexistente.');
            vista('reserva', $detalle + ['titulo'=>'Detalle de reserva']);
            break;
        case 'reserva_estado':
            exigirPost();
            $id = entero($_POST['id'] ?? '');
            (new ReservaService(bd()))->cambiarEstado($id, texto($_POST,'estado'));
            flash('Estado actualizado.');
            redirigir('reserva', ['id'=>$id]);
        case 'informe':
            $filas = (new InformeRepository(bd()))->porFamilia();
            vista('informe', compact('filas') + ['titulo'=>'Importes por familia']);
            break;
        case 'importar':
            if ($post) {
                exigirPost();
                $f = $_FILES['csv'] ?? [];
                if (($f['error'] ?? null) !== UPLOAD_ERR_OK || !is_int($f['size'] ?? null)
                    || $f['size'] > 1048576 || !is_string($f['tmp_name'] ?? null)
                    || !is_uploaded_file($f['tmp_name'])) {
                    throw new ErrorValidacion('Sube un CSV de hasta 1 MiB.');
                }
                $_SESSION['importacion'] = (new ImportadorCsv(bd()))->importar($f['tmp_name']);
                flash('Importación finalizada.');
                redirigir('importar');
            }
            $resultado = $_SESSION['importacion'] ?? null;
            unset($_SESSION['importacion']);
            vista('importar', compact('resultado') + ['titulo'=>'Importar clientes']);
            break;
        default: throw new NoEncontrado('Ruta inexistente.');
    }
} catch (Pendiente $e) {
    http_response_code(501);
    vista('error', ['titulo'=>'Actividad pendiente','mensaje'=>$e->getMessage()]);
} catch (ErrorValidacion $e) {
    http_response_code(422);
    vista('error', ['titulo'=>'Revisa los datos','mensaje'=>$e->getMessage()]);
} catch (NoEncontrado $e) {
    http_response_code(404);
    vista('error', ['titulo'=>'No encontrado','mensaje'=>$e->getMessage()]);
} catch (PDOException $e) {
    error_log('PostgreSQL SQLSTATE=' . $e->getCode());
    http_response_code(in_array(substr((string)$e->getCode(),0,2),['22','23'],true)?409:500);
    vista('error', ['titulo'=>'Error de base de datos','mensaje'=>mensajeBD($e)]);
} catch (Throwable $e) {
    error_log(get_class($e) . ' en ' . basename($e->getFile()) . ':' . $e->getLine());
    http_response_code(500);
    vista('error', ['titulo'=>'Error de aplicación','mensaje'=>'Revisa la configuración y el registro de PHP.']);
}
