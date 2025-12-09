<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">

            <h3 class="mb-3">Iniciar sesion</h3>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('login/do') ?>" method="POST">

                <div class="mb-3">
                    <label>Usuario</label>
                    <input type="text" name="usuario" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Clave</label>
                    <input type="password" name="clave" class="form-control">
                </div>

                <button class="btn btn-primary w-100">Entrar</button>
            </form>

        </div>
    </div>
</div>

</body>
</html>

