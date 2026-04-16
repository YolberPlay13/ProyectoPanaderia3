<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ClientesModel extends CI_Model {

    private $tabla = "clientes";

    public function __construct() {
        parent::__construct();
    }

    /**
     * Lista para pantalla principal: solo clientes activos (como antes),
     * sin Consumidor Final (id 1), con saldo total de deuda (0 si no tiene).
     */
    public function obtenerClientesActivosConSaldo() {
        $this->db->select('
            c.id_cliente,
            c.nombres_apellidos_cliente,
            c.cedula_cliente,
            c.estado_cliente,
            IFNULL(SUM(d.saldo_actual), 0) AS saldo_actual
        ', false);
        $this->db->from('clientes c');
        $this->db->join('deuda d', 'd.cliente = c.id_cliente', 'left');
        $this->db->where('c.estado_cliente', 1);
        $this->db->where('c.id_cliente >', 1);
        $this->db->group_by('c.id_cliente');
        $this->db->order_by('c.nombres_apellidos_cliente', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Solo clientes con saldo pendiente > 0 (cuentas por cobrar).
     */
    public function obtenerClientesConDeuda() {
        $this->db->select('
            c.id_cliente,
            c.nombres_apellidos_cliente,
            c.cedula_cliente,
            c.estado_cliente,
            IFNULL(SUM(d.saldo_actual), 0) AS saldo_actual
        ', false);
        $this->db->from('clientes c');
        $this->db->join('deuda d', 'd.cliente = c.id_cliente', 'inner');
        $this->db->where('c.estado_cliente', 1);
        $this->db->where('c.id_cliente >', 1);
        $this->db->group_by('c.id_cliente');
        $this->db->having('IFNULL(SUM(d.saldo_actual),0) > 0', null, false);
        $this->db->order_by('c.nombres_apellidos_cliente', 'ASC');
        return $this->db->get()->result();
    }

    public function getAll() {
        $this->db->where('estado_cliente', 1);
        return $this->db->get($this->tabla)->result();
    }

    public function getById($id) {
        $this->db->select('
            c.*,
            IFNULL(SUM(d.saldo_actual), 0) AS saldo_actual
        ', false);
        $this->db->from('clientes c');
        $this->db->join('deuda d', 'd.cliente = c.id_cliente', 'left');
        $this->db->where('c.id_cliente', $id);
        $this->db->group_by('c.id_cliente');
        return $this->db->get()->row();
    }

    public function insert($data) {
        return $this->db->insert($this->tabla, $data);
    }

    public function update($id, $data) {
        $this->db->where('id_cliente', $id);
        return $this->db->update($this->tabla, $data);
    }

    public function changeEstado($id, $estado) {
        $this->db->where('id_cliente', $id);
        return $this->db->update($this->tabla, ['estado_cliente' => $estado]);
    }
}
