<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ventas extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('VentasModel');
        $this->load->model('DeudaModel');
        $this->load->model('DetalleVentasModel');
        $this->load->model('ClientesModel');
        $this->load->model('ProductosModel');
        $this->load->library('session');
    }

    public function index() {
        $data['ventas']    = $this->VentasModel->getVentas();
        $clientes = $this->ClientesModel->getAll();
        $data['clientes'] = array_values(array_filter($clientes, function ($c) {
            return (int) $c->id_cliente !== 6;
        }));
        $data['productos'] = $this->ProductosModel->getActive();
        $this->load->view('ventas/index', $data);
    }

    /**
     * Normaliza tipo_pago al ENUM de ventas: CONTADO | TRASNFERENCIA | FIADO
     * (ejecutar application/sql/db_alcostocol_updates.sql si el ENUM aún no incluye FIADO)
     */
    private function normalizarTipoPago($raw) {
        $t = strtoupper(trim((string) $raw));
        if ($t === 'TRANFERENCIA' || $t === 'TRANSFERENCIA' || $t === 'TRASFERENCIA') {
            $t = 'TRASNFERENCIA';
        }
        $permitidos = ['CONTADO', 'TRASNFERENCIA', 'FIADO'];
        if (!in_array($t, $permitidos, true)) {
            $t = 'CONTADO';
        }
        return $t;
    }

    public function guardar() {
        $id_usuario = $this->session->userdata('id_usuario');
        $tipo_pago = $this->normalizarTipoPago($this->input->post('tipo_pago'));

        $id_cliente_post = (int) ($this->input->post('cliente') ?: 0);

        $dataVenta = array(
            'fecha_venta'   => $this->input->post('fecha_venta') ?: date('Y-m-d H:i:s'),
            'tipo_pago'     => $tipo_pago,
            'id_cliente'    => $id_cliente_post ?: null,
            'total_venta'   => floatval($this->input->post('total_venta')),
            'id_usuario'    => $id_usuario,
            'estado_venta'  => (int) ($this->input->post('estado_venta') ?: 1)
        );

        $productos  = $this->input->post('producto') ?? [];
        $cantidades = $this->input->post('cantidad') ?? [];
        $precios    = $this->input->post('precio') ?? [];

        $this->db->trans_start();

        $id_venta = $this->VentasModel->guardarVenta($dataVenta);

        if ($id_venta && !empty($productos)) {
            for ($i = 0; $i < count($productos); $i++) {
                $detalle = array(
                    'id_venta'             => $id_venta,
                    'producto_vendido'     => $productos[$i],
                    'cantidad_vendida'     => (int) ($cantidades[$i] ?? 0),
                    'precio_venta'         => floatval($precios[$i] ?? 0),
                    'estado_detalle_venta' => 1
                );
                $this->DetalleVentasModel->insertDetalle($detalle);
                $this->ProductosModel->restarStock($productos[$i], $cantidades[$i]);
            }
        }

        // Fiado → fila en tabla deuda (nunca para Consumidor Final id 1)
        if ($id_venta && $tipo_pago === 'FIADO' && $id_cliente_post > 1) {
            $total_venta = floatval($this->input->post('total_venta'));
            if ($total_venta > 0) {
                $this->DeudaModel->crearOActualizarDeudaPorVenta($id_venta, $id_cliente_post, $total_venta);
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            $this->session->set_flashdata('error', 'No se pudo guardar la venta. Intente de nuevo.');
        } else {
            $this->session->set_flashdata('success', 'Venta registrada correctamente');
        }
        redirect('Ventas/index');
    }

    public function Historial() {
        $data['historial'] = $this->DetalleVentasModel->obtenerHistorialCompleto();
        $this->load->view('ventas/historial', $data);
    }
}
