<!DOCTYPE html>
<html>
<head>
    <title>Editar cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>Editar cliente</h2>

<form action="/clientes/actualizar" method="POST" class="mt-3">

    <input type="hidden" name="id" value="<?= $cliente['id'] ?>">

    <div class="mb-3">
        <label>Nombres</label>
        <input type="text" name="nombres" class="form-control" value="<?= $cliente['nombres'] ?>">
    </div>

    <div class="mb-3">
        <label>Apellidos</label>
        <input type="text" name="apellidos" class="form-control" value="<?= $cliente['apellidos'] ?>">
    </div>

    <div class="mb-3">
        <label>Documento</label>
        <input type="text" name="documento" class="form-control" value="<?= $cliente['documento'] ?>">
    </div>

    <div class="mb-3">
        <label>Direccion</label>
        <input type="text" name="direccion" class="form-control" value="<?= $cliente['direccion'] ?>">
    </div>

    <div class="mb-3">
        <label>Telefono</label>
        <input type="text" name="telefono" class="form-control" value="<?= $cliente['telefono'] ?>">
    </div>

    <div class="mb-3">
        <label>Correo</label>
        <input type="email" name="correo" class="form-control" value="<?= $cliente['correo'] ?>">
    </div>

    <button class="btn btn-success">Actualizar</button>
    <a href="/clientes" class="btn btn-secondary">Cancelar</a>

</form>

</body>
</html>
