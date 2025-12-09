<!DOCTYPE html>
<html>
<head>
    <title>Clientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>Lista de clientes</h2>

<?php if(session()->getFlashdata('msg')): ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('msg') ?>
    </div>
<?php endif; ?>

<a href="<?= base_url('/clientes/crear')?>" class="btn btn-primary mb-3">Agregar cliente</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nombres</th>
            <th>Apellidos</th>
            <th>Documento</th>
            <th>Direccion</th>
            <th>Telefono</th>
            <th>Correo</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach($clientes as $c): ?>
        <tr>
            <td><?= $c['nombres'] ?></td>
            <td><?= $c['apellidos'] ?></td>
            <td><?= $c['documento'] ?></td>
            <td><?= $c['direccion'] ?></td>
            <td><?= $c['telefono'] ?></td>
            <td><?= $c['correo'] ?></td>
            <td>
                <a href="/clientes/editar/<?= $c['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                <a href="/clientes/eliminar/<?= $c['id'] ?>" class="btn btn-danger btn-sm">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
