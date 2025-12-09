<!DOCTYPE html>
<html>
<head>
    <title>Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>Lista de Productos</h2>

<?php if(session()->getFlashdata('msg')): ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('msg') ?>
    </div>
<?php endif; ?>

<a href="<?= base_url('/productos/crear')?>" class="btn btn-primary mb-3">Agregar producto</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Categoria</th>
            <th>Talla</th>
            <th>Color</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach($productos as $p): ?>
        <tr>
            <td><?= $p['nombre'] ?></td>
            <td><?= $p['categoria'] ?></td>
            <td><?= $p['talla'] ?></td>
            <td><?= $p['color'] ?></td>
            <td><?= $p['precio'] ?></td>
            <td><?= $p['stock'] ?></td>
            <td>
                <a class="btn btn-warning btn-sm" href="/productos/editar/<?= $p['id'] ?>">Editar</a>
                <a class="btn btn-danger btn-sm" href="/productos/eliminar/<?= $p['id'] ?>">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>

