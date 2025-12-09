<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2>Registrar venta</h2>

    <form action="<?= base_url('ventas/guardar') ?>" method="post">

        <div class="mb-3">
            <label>Cliente:</label>
            <select name="id_cliente" class="form-control" required>
                <option value="">Seleccione...</option>
                <?php foreach ($clientes as $c): ?>
                    <option value="<?= $c['id'] ?>">
                        <?= $c['nombres'] . ' ' . $c['apellidos'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <h4>Productos</h4>

        <table class="table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $p): ?>
                <tr>
                    <td>
                        <input type="hidden" name="id_producto[]" value="<?= $p['id'] ?>">
                        <?= $p['nombre'] ?>
                    </td>
                    <td>
                        <input type="number" name="cantidad[]" class="form-control" value="0" min="0">
                    </td>
                    <td>
                        <input type="number" name="precio[]" class="form-control" value="<?= $p['precio'] ?>" step="0.01">
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <button type="submit" class="btn btn-primary">Guardar venta</button>
        <a href="<?= base_url('ventas') ?>" class="btn btn-secondary">Cancelar</a>

    </form>
</div>

</body>
</html>

