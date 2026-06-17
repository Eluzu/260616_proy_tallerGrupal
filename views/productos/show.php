<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles del Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include 'views/layouts/navbar.php'; ?>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="h5 mb-0 text-center">Detalles del Producto</h3>
                </div>
                <div class="card-body text-center">
                    <?php $img = $producto['pro_imagen'] ? $producto['pro_imagen'] : 'default.png'; ?>
                    <img src="uploads/<?= $img ?>" width="200" class="img-thumbnail rounded mb-3 border-2 border-primary">
                    
                    <ul class="list-group list-group-flush text-start mt-2">
                        <li class="list-group-item"><strong>ID:</strong> <?= $producto['pro_id'] ?></li>
                        <li class="list-group-item"><strong>Descripción:</strong> <span class="text-primary fw-bold"><?= $producto['pro_descripcion'] ?></span></li>
                        <li class="list-group-item"><strong>Categoría:</strong> <?= $producto['cat_nombre'] ?></li>
                        <li class="list-group-item"><strong>Marca:</strong> <?= $producto['mar_nombre'] ?></li>
                        <li class="list-group-item"><strong>Unidad de Medida:</strong> <?= $producto['pro_umedida'] ?></li>
                        <li class="list-group-item"><strong>Stock en Bodega:</strong> <?= $producto['pro_stock'] ?></li>
                        <li class="list-group-item"><strong>Precio Compra:</strong> $<?= number_format($producto['pro_precio_c'], 2) ?></li>
                        <li class="list-group-item"><strong>Precio Venta:</strong> <strong class="text-success">$<?= number_format($producto['pro_precio_v'], 2) ?></strong></li>
                        <li class="list-group-item"><strong>Fecha Elaboración:</strong> <?= $producto['pro_fecha_elab'] ?></li>
                        <li class="list-group-item"><strong>Paga IVA:</strong> <span class="badge <?= $producto['pro_paga_iva'] ? 'bg-success' : 'bg-secondary' ?>"><?= $producto['pro_paga_iva'] ? 'Sí' : 'No'; ?></span></li>
                    </ul>
                </div>
                <div class="card-footer text-center">
                    <a href="index.php" class="btn btn-secondary">Volver al Inventario</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>