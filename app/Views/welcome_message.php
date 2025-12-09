<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Ventas - Inicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<?php if (session()->get('usuario_id')): ?>
    <p>Usuario: <?= session()->get('usuario_nombre') ?> | <a href="<?= base_url('logout')?>">Salir</a></p>
<?php else: ?>
    <p><a href="/login">Iniciar sesion</a></p>
<?php endif; ?>

    <h1 class="mb-4">Sistema de Ventas</h1>
    <p class="mb-4">
        Bienvenido a al sistema de ventas de ropa.
    </p>

    <div class="row g-3">

    <div class="col-md-4">
        <div class="card p-3">
            <h5>Productos</h5>
            <p class="mb-2">Registro y listado de productos de ropa.</p>
            <a href="<?= base_url('productos') ?>" class="btn btn-primary btn-sm">Ir a productos</a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3">
            <h5>Clientes</h5>
            <p class="mb-2">Modulo de clientes.</p>
            <a href="<?= base_url('clientes') ?>" class="btn btn-primary btn-sm">Ir a clientes</a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3">
            <h5>Ventas</h5>
            <p class="mb-2">Registro de ventas.</p>
            <a href="<?= base_url('ventas') ?>" class="btn btn-primary btn-sm">Ir a ventas</a>
        </div>
    </div>

</div>


</div>

</body>
</html>

