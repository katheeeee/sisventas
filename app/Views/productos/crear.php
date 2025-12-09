<!DOCTYPE html>
<html>
<head>
    <title>Nuevo Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>Registrar Producto</h2>

<form action="<?= base_url('productos/guardar')?>" method="POST" class="mt-3">

    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control">
    </div>

    <div class="mb-3">
        <label>Categoria</label>
        <input type="text" name="categoria" class="form-control">
    </div>

    <div class="mb-3">
        <label>Talla</label>
        <input type="text" name="talla" class="form-control">
    </div>

    <div class="mb-3">
        <label>Color</label>
        <input type="text" name="color" class="form-control">
    </div>

    <div class="mb-3">
        <label>Descripcion</label>
        <textarea name="descripcion" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Precio</label>
        <input type="number" name="precio" step="0.01" class="form-control">
    </div>

    <div class="mb-3">
        <label>Stock</label>
        <input type="number" name="stock" class="form-control">
    </div>

    <button class="btn btn-success">Guardar</button>
    <a href="/productos" class="btn btn-secondary">Cancelar</a>
</form>

</body>
</html>
