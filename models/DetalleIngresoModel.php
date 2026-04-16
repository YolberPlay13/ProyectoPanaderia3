<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DetalleIngresoModel extends CI_Model {
    private $table = "detalle_ingreso";

    public function __construct(){
        parent::__construct();
    }

    public function obtenerHistorialCompleto()
    {
        $this->db->select('
            d.id_detalle_ingreso,
            d.id_ingreso,
            d.cantidad_ingresada,
            d.precio_ingreso,
            d.estado_detalle_ingreso,
            i.fecha_ingreso,
            p.nombre_producto,
            pr.nombre_proveedor
        ');

        $this->db->from('detalle_ingreso d');

        // relacion detalle -> ingreso
        $this->db->join('ingresos i', 'd.id_ingreso = i.id_ingreso');

        // relacion detalle -> producto
        $this->db->join('productos p', 'd.producto_ingresado = p.id_producto');

        // ingreso -> proveedor
        $this->db->join('proveedores pr', 'i.proveedor = pr.id_proveedor');

        $this->db->order_by('d.id_detalle_ingreso', 'DESC');

        return $this->db->get()->result();
    }

    public function getDetallesByIngreso($id_ingreso){
        $this->db->select('d.*, p.nombre as nombre_producto');
        $this->db->from('detalle_ingreso d');
        $this->db->join('productos p', 'd.producto_ingresado = p.id', 'left');
        $this->db->where('d.id_ingreso', $id_ingreso);
        return $this->db->get()->result();
    }

    public function insertarDetalle($data){
        return $this->db->insert('detalle_ingreso', $data);
    }

    public function eliminarDetalle($id){
        return $this->db->delete('detalle_ingreso', ['id_detalle_ingreso' => $id]);
    }
}
