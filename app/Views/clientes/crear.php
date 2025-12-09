<!DOCTYPE html>
<html>
<head>
    <title>Nuevo cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>Registrar cliente</h2>

<form action="<?= base_url('clientes/guardar')?>" method="POST" class="mt-3">

    <div class="mb-3">
        <label>Nombres</label>
        <input type="text" name="nombres" class="form-control">
    </div>

    <div class="mb-3">
        <label>Apellidos</label>
        <input type="text" name="apellidos" class="form-control">
    </div>

    <div class="mb-3">
        <label>Documento</label>
        <input type="text" name="documento" class="form-control">
    </div>

    <div class="mb-3">
        <label>Direccion</label>
        <input type="text" name="direccion" class="form-control">
    </div>

    <div class="mb-3">
        <label>Telefono</label>
        <input type="text" name="telefono" class="form-control">
    </div>

    <div class="mb-3">
        <label>Correo</label>
        <input type="email" name="correo" class="form-control">
    </div>

    <button class="btn btn-success">Guardar</button>
    <a href="/clientes" class="btn btn-secondary">Cancelar</a>

</form>

</body>
</html>
