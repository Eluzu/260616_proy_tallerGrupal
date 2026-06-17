<?php

class Producto
{
  private $conn;
  private $tabla = "productos";

  public function __construct($db)
  {
    $this->conn = $db;
  }

  // LISTAR PRODUCTOS CON SUS MARCAS Y CATEGORÍAS
  public function listar()
  {
    $sql = "SELECT p.*, m.mar_nombre, c.cat_nombre 
            FROM {$this->tabla} p 
            INNER JOIN marcas m ON p.mar_id = m.mar_id 
            INNER JOIN categorias c ON p.cat_id = c.cat_id
            ORDER BY p.pro_id DESC";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt;
  }

  // BUSCAR POR ID
  public function buscar($id)
  {
    $sql = "SELECT p.*, m.mar_nombre, c.cat_nombre 
            FROM {$this->tabla} p 
            INNER JOIN marcas m ON p.mar_id = m.mar_id 
            INNER JOIN categorias c ON p.cat_id = c.cat_id 
            WHERE p.pro_id = :id";
    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  // OBTENER CATÁLOGOS PARA LOS FORMULARIOS
  public function listarCategorias() {
    $stmt = $this->conn->prepare("SELECT * FROM categorias ORDER BY cat_nombre ASC");
    $stmt->execute();
    return $stmt;
  }

  public function listarMarcas() {
    $stmt = $this->conn->prepare("SELECT * FROM marcas ORDER BY mar_nombre ASC");
    $stmt->execute();
    return $stmt;
  }

  // INSERTAR
  public function guardar($desc, $umedida, $stock, $precio_c, $precio_v, $fecha, $iva, $img, $mar_id, $cat_id) {
    $sql = "INSERT INTO {$this->tabla} (pro_descripcion, pro_umedida, pro_stock, pro_precio_c, pro_precio_v, pro_fecha_elab, pro_paga_iva, pro_imagen, mar_id, cat_id)
            VALUES(:desc, :umedida, :stock, :precio_c, :precio_v, :fecha, :iva, :img, :mar_id, :cat_id)";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(':desc', $desc, PDO::PARAM_STR);
    $stmt->bindParam(':umedida', $umedida, PDO::PARAM_STR);
    $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);
    $stmt->bindParam(':precio_c', $precio_c, PDO::PARAM_STR);
    $stmt->bindParam(':precio_v', $precio_v, PDO::PARAM_STR);
    $stmt->bindParam(':fecha', $fecha, PDO::PARAM_STR);
    $stmt->bindParam(':iva', $iva, PDO::PARAM_INT);
    $stmt->bindParam(':img', $img, PDO::PARAM_STR);
    $stmt->bindParam(':mar_id', $mar_id, PDO::PARAM_INT);
    $stmt->bindParam(':cat_id', $cat_id, PDO::PARAM_INT);
    return $stmt->execute();
  }

  // ACTUALIZAR
  public function actualizar($id, $desc, $umedida, $stock, $precio_c, $precio_v, $fecha, $iva, $img, $mar_id, $cat_id) {
    $sql = "UPDATE {$this->tabla} SET
                pro_descripcion = :desc, pro_umedida = :umedida, pro_stock = :stock,
                pro_precio_c = :precio_c, pro_precio_v = :precio_v, pro_fecha_elab = :fecha,
                pro_paga_iva = :iva, pro_imagen = :img, mar_id = :mar_id, cat_id = :cat_id
            WHERE pro_id = :id";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':desc', $desc, PDO::PARAM_STR);
    $stmt->bindParam(':umedida', $umedida, PDO::PARAM_STR);
    $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);
    $stmt->bindParam(':precio_c', $precio_c, PDO::PARAM_STR);
    $stmt->bindParam(':precio_v', $precio_v, PDO::PARAM_STR);
    $stmt->bindParam(':fecha', $fecha, PDO::PARAM_STR);
    $stmt->bindParam(':iva', $iva, PDO::PARAM_INT);
    $stmt->bindParam(':img', $img, PDO::PARAM_STR);
    $stmt->bindParam(':mar_id', $mar_id, PDO::PARAM_INT);
    $stmt->bindParam(':cat_id', $cat_id, PDO::PARAM_INT);
    return $stmt->execute();
  }

  // ELIMINAR
  public function eliminar($id)
  {
    $sql = "DELETE FROM {$this->tabla} WHERE pro_id = :id";
    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
  }
}