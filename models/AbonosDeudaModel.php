<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AbonosDeudaModel extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function listarPorVenta($id_ventas) {
        $id_ventas = (int) $id_ventas;
        $this->db->where('id_ventas', $id_ventas);
        $this->db->order_by('fecha_abono', 'ASC');
        return $this->db->get('abonos_deuda')->result();
    }

    public function listarPorVentas(array $ids) {
        if (empty($ids)) {
            return [];
        }
        $this->db->where_in('id_ventas', $ids);
        $this->db->order_by('fecha_abono', 'ASC');
        return $this->db->get('abonos_deuda')->result();
    }
}
