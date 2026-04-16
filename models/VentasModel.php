<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VentasModel extends CI_Model {

    public function __construct(){
        parent::__construct();
    }

    public function getVentas(){

        $this->db->select('
        v.id_venta,
        v.fecha_venta,
        v.total_venta,
        v.estado_venta,
        c.nombres_apellidos_cliente AS cliente_nombre
    ');

    $this->db->from('ventas v');

    $this->db->join(
        'clientes c',
        'v.id_cliente = c.id_cliente',
        'left'
    );

    $this->db->order_by('v.id_venta','DESC');

    return $this->db->get()->result();
    }

    public function guardarVenta($data){
        $this->db->insert('ventas', $data);
        return $this->db->insert_id();
    }

    public function eliminarVenta($id){
        $this->db->where('id_venta', $id); // ✅ corregido
        return $this->db->delete('ventas');
    }
    
}