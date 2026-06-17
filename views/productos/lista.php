<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario de Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include 'views/layouts/navbar.php'; ?>

<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Inventario de Productos</h2>
        <a href="index.php?action=create" class="btn btn-primary">Nuevo Producto</a>
    </div>
    
    <div class="table-responsive shadow-sm bg-white p-3 rounded">
        <table class="table table-bordered table-striped table-hover align-middle mb-0">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Imagen</th>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Marca</th>
                    <th>Stock</th>
                    <th>Precio Venta</th>
                    <th>IVA</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $productos->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td class="text-center"><?= $row['pro_id'] ?></td>
                        <td class="text-center">
                            <?php $img = $row['pro_imagen'] ? $row['pro_imagen'] : 'default.png'; ?>
                            <img src="uploads/<?= $img ?>" width="60" class="img-thumbnail rounded">
                        </td>
                        <td><?= $row['pro_descripcion'] ?> <br><small class="text-muted"><?= $row['pro_umedida'] ?></small></td>
                        <td><?= $row['cat_nombre'] ?></td>
                        <td><?= $row['mar_nombre'] ?></td>
                        <td class="text-center fw-bold"><?= $row['pro_stock'] ?></td>
                        <td class="text-end text-success fw-bold">$<?= number_format($row['pro_precio_v'], 2) ?></td>
                        <td class="text-center">
                            <span class="badge <?= $row['pro_paga_iva'] ? 'bg-success' : 'bg-secondary' ?>"><?= $row['pro_paga_iva'] ? 'Sí' : 'No' ?></span>
                        </td>
                        <td class="text-center">
                            <a href="index.php?action=show&id=<?= $row['pro_id'] ?>" class="btn btn-sm btn-info text-white">Ver</a>
                            <a href="index.php?action=edit&id=<?= $row['pro_id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                            <button type="button" onclick="confirmarEliminacion(<?= $row['pro_id'] ?>)" class="btn btn-sm btn-danger">Eliminar</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<!-- 1. Cargar SweetAlert2 vía CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // 2. Función para confirmar la eliminación (Sustituye al confirm nativo)
    function confirmarEliminacion(id) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "¡No podrás revertir esto y el producto será eliminado!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Si el usuario hace clic en "Sí, eliminar", lo enviamos a la URL de borrar
                window.location.href = 'index.php?action=delete&id=' + id;
            }
        });
    }

    // 3. Mostrar alerta flotante (Toast) si hay un mensaje en la sesión de PHP
    <?php if (isset($_SESSION['mensaje'])): ?>
        const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true });
        Toast.fire({ icon: '<?= $_SESSION['tipo_mensaje'] ?>', title: '<?= $_SESSION['mensaje'] ?>' });
        <?php unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']); // Limpiamos la sesión para que no se repita al recargar ?>
    <?php endif; ?>
</script>
</body>
</html>