<!DOCTYPE html>
<html>
<head>
    <title>Editar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>Editar Producto</h2>

<form action="/productos/actualizar" method="POST">

    <input type="hidden" name="id" value="<?= $producto['id'] ?>">

    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control" value="<?= $producto['nombre'] ?>">
    </div>

    <div class="mb-3">
        <label>Categoria</label>
        <input type="text" name="categoria" class="form-control" value="<?= $producto['categoria'] ?>">
    </div>

    <div class="mb-3">
        <label>Talla</label>
        <input type="text" name="talla" class="form-control" value="<?= $producto['talla'] ?>">
    </div>

    <div class="mb-3">
        <label>Color</label>
        <input type="text" name="color" class="form-control" value="<?= $producto['color'] ?>">
    </div>

    <div class="mb-3">
        <label>Descripcion</label>
        <textarea name="descripcion" class="form-control"><?= $producto['descripcion'] ?></textarea>
    </div>

    <div class="mb-3">
        <label>Precio</label>
        <input type="number" step="0.01" name="precio" class="form-control" value="<?= $producto['precio'] ?>">
    </div>

    <div class="mb-3">
        <label>Stock</label>
        <input type="number" name="stock" class="form-control" value="<?= $producto['stock'] ?>">
    </div>

    <button class="btn btn-success">Actualizar</button>
    <a href="/productos" class="btn btn-secondary">Cancelar</a>

</form>

</body>
</html>
