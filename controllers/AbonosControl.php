<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AbonosControl extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('DeudaModel');
        $this->load->model('ClientesModel');
        $this->load->library('session');
    }

    public function index() {
        $data['ventas_deuda'] = $this->DeudaModel->listarVentasConSaldoPendiente();
        $data['clientes'] = $this->ClientesModel->obtenerClientesActivosConSaldo();
        $this->load->view('abonos/index', $data);
    }

    public function guardar() {
        $id_ventas = (int) $this->input->post('id_ventas');
        $monto = floatval($this->input->post('monto'));
        $id_usuario = $this->session->userdata('id_usuario');

        if ($id_ventas <= 0 || $monto <= 0) {
            $this->session->set_flashdata('error', 'Seleccione una venta con deuda e ingrese un monto válido.');
            redirect('AbonosControl');
            return;
        }

        $this->db->trans_start();
        $res = $this->DeudaModel->registrarAbono($id_ventas, $monto, $id_usuario);
        $this->db->trans_complete();

        if (!$res['ok']) {
            $this->session->set_flashdata('error', $res['mensaje'] ?? 'No se pudo registrar el abono.');
        } else {
            $this->session->set_flashdata('success', 'Abono registrado. Saldo restante: $' . number_format($res['saldo_restante'], 2));
        }
        redirect('AbonosControl');
    }
}
