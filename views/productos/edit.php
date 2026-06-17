<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include 'views/layouts/navbar.php'; ?>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="mb-4 text-center">Editar Producto</h2>
            <form action="index.php?action=update" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
                <input type="hidden" name="pro_id" value="<?= $producto['pro_id'] ?>">
                
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-bold">Descripción</label>
                        <input type="text" name="pro_descripcion" value="<?= $producto['pro_descripcion'] ?>" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Unidad de Medida</label>
                        <input type="text" name="pro_umedida" value="<?= $producto['pro_umedida'] ?>" class="form-control" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Categoría</label>
                        <select name="cat_id" class="form-select" required>
                            <?php while ($cat = $categorias->fetch(PDO::FETCH_ASSOC)): ?>
                                <option value="<?= $cat['cat_id'] ?>" <?= $cat['cat_id'] == $producto['cat_id'] ? 'selected' : '' ?>><?= $cat['cat_nombre'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Marca</label>
                        <select name="mar_id" class="form-select" required>
                            <?php while ($mar = $marcas->fetch(PDO::FETCH_ASSOC)): ?>
                                <option value="<?= $mar['mar_id'] ?>" <?= $mar['mar_id'] == $producto['mar_id'] ? 'selected' : '' ?>><?= $mar['mar_nombre'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Stock</label>
                        <input type="number" name="pro_stock" value="<?= $producto['pro_stock'] ?>" class="form-control" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Precio Compra ($)</label>
                        <input type="number" step="0.01" name="pro_precio_c" value="<?= $producto['pro_precio_c'] ?>" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Precio Venta ($)</label>
                        <input type="number" step="0.01" name="pro_precio_v" value="<?= $producto['pro_precio_v'] ?>" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Fecha Elaboración</label>
                        <input type="date" name="pro_fecha_elab" value="<?= $producto['pro_fecha_elab'] ?>" class="form-control">
                    </div>
                </div>
                
                <div class="mb-3 text-center">
                    <?php $img = $producto['pro_imagen'] ? $producto['pro_imagen'] : 'default.png'; ?>
                    <img src="uploads/<?= $img ?>" width="120" class="img-thumbnail rounded mb-2">
                    <br>
                    <label class="form-label fw-bold">Cambiar imagen</label>
                    <input type="file" name="pro_imagen" class="form-control">
                </div>
                
                <div class="mb-4 form-check">
                    <input type="checkbox" name="pro_paga_iva" <?= $producto['pro_paga_iva'] ? 'checked' : '' ?> class="form-check-input" id="ivaCheck">
                    <label class="form-check-label" for="ivaCheck">Graba IVA</label>
                </div>
                <button type="submit" class="btn btn-primary w-100">Actualizar Producto</button>
                <a href="index.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>