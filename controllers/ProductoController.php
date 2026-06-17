<?php

require_once 'config/database.php';
require_once 'models/Producto.php';

class ProductoController
{
    private $modelo;

    public function __construct()
    {
        $db = new Database();
        $conexion = $db->conectar();
        $this->modelo = new Producto($conexion);
    }

    public function index()
    {
        $productos = $this->modelo->listar();
        include 'views/productos/lista.php';
    }

    public function create()
    {
        $categorias = $this->modelo->listarCategorias();
        $marcas = $this->modelo->listarMarcas();
        include 'views/productos/create.php';
    }

    public function store()
    {
        $nombreFoto = "default.png";

        if (!empty($_FILES['pro_imagen']['name'])) {
            $nombreFoto = time() . "_" . $_FILES['pro_imagen']['name'];
            move_uploaded_file($_FILES['pro_imagen']['tmp_name'], "uploads/" . $nombreFoto);
        }

        $paga_iva = isset($_POST['pro_paga_iva']) ? 1 : 0;

        $this->modelo->guardar(
            $_POST['pro_descripcion'],
            $_POST['pro_umedida'],
            $_POST['pro_stock'],
            $_POST['pro_precio_c'],
            $_POST['pro_precio_v'],
            $_POST['pro_fecha_elab'],
            $paga_iva,
            $nombreFoto,
            $_POST['mar_id'],
            $_POST['cat_id']
        );

        $_SESSION['mensaje'] = "Producto creado con éxito.";
        $_SESSION['tipo_mensaje'] = "success";
        header("Location:index.php?action=index");
    }

    public function show($id)
    {
        $producto = $this->modelo->buscar($id);
        include 'views/productos/show.php';
    }

    public function edit($id)
    {
        $producto = $this->modelo->buscar($id);
        $categorias = $this->modelo->listarCategorias();
        $marcas = $this->modelo->listarMarcas();
        include 'views/productos/edit.php';
    }

    public function update()
    {
        $producto = $this->modelo->buscar($_POST['pro_id']);
        $fotoActual = $producto['pro_imagen'];

        if (!empty($_FILES['pro_imagen']['name'])) {
            $fotoActual = time() . '_' . $_FILES['pro_imagen']['name'];
            move_uploaded_file($_FILES['pro_imagen']['tmp_name'], 'uploads/' . $fotoActual);
        }

        $paga_iva = isset($_POST['pro_paga_iva']) ? 1 : 0;

        $this->modelo->actualizar(
            $_POST['pro_id'],
            $_POST['pro_descripcion'],
            $_POST['pro_umedida'],
            $_POST['pro_stock'],
            $_POST['pro_precio_c'],
            $_POST['pro_precio_v'],
            $_POST['pro_fecha_elab'],
            $paga_iva,
            $fotoActual,
            $_POST['mar_id'],
            $_POST['cat_id']
        );

        $_SESSION['mensaje'] = "Producto actualizado correctamente.";
        $_SESSION['tipo_mensaje'] = "success";
        header("Location:index.php?action=index");
    }

    public function delete($id)
    {
        $producto = $this->modelo->buscar($id);
        if (!empty($producto['pro_imagen']) && $producto['pro_imagen'] !== 'default.png' && file_exists('uploads/' . $producto['pro_imagen'])) {
            unlink('uploads/' . $producto['pro_imagen']);
        }
        $this->modelo->eliminar($id);
        $_SESSION['mensaje'] = "Producto eliminado del inventario.";
        $_SESSION['tipo_mensaje'] = "success";
        header("Location:index.php?action=index");
    }
}