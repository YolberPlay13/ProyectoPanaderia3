<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DetalleVentasModel extends CI_Model {
    private $table = "detalle_ventas";

    public function __construct() {
        parent::__construct();
    }

    public function insertDetalle($data) {
        return $this->db->insert($this->table, $data);
    }

    public function obtenerHistorialCompleto() {
        $this->db->select('
            d.id_detalle_ventas,
            d.id_venta,
            d.producto_vendido,
            d.cantidad_vendida,
            d.precio_venta,
            d.estado_detalle_venta,
            v.fecha_venta,
            v.tipo_pago,
            v.total_venta,
            p.nombre_producto,
            c.nombres_apellidos_cliente AS cliente_nombre
        ');

        $this->db->from('detalle_ventas d');
        $this->db->join('ventas v', 'd.id_venta = v.id_venta');
        $this->db->join('productos p', 'd.producto_vendido = p.id_producto');
        $this->db->join('clientes c', 'v.id_cliente = c.id_cliente', 'left');

        $this->db->order_by('d.id_detalle_ventas', 'DESC');

        return $this->db->get()->result();
    }
}
