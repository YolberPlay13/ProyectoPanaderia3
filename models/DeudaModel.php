<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DeudaModel extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Tabla deuda: PK id_ventas (= id de venta), cliente, total_deuda, saldo_actual
     */
    public function getByVentaId($id_ventas) {
        return $this->db->get_where('deuda', ['id_ventas' => (int) $id_ventas], 1)->row();
    }

    public function crearOActualizarDeudaPorVenta($id_venta, $id_cliente, $total_venta) {
        $id_venta   = (int) $id_venta;
        $id_cliente = (int) $id_cliente;
        $total_venta = (float) $total_venta;

        if ($id_cliente <= 1 || $total_venta <= 0) {
            return false;
        }

        $existe = $this->getByVentaId($id_venta);
        if ($existe) {
            return $this->db->where('id_ventas', $id_venta)->update('deuda', [
                'cliente' => $id_cliente,
                'total_deuda' => $total_venta,
                'saldo_actual' => $total_venta,
                'estado_deuda' => 1,
            ]);
        }

        return $this->db->insert('deuda', [
            'id_ventas' => $id_venta,
            'cliente' => $id_cliente,
            'total_deuda' => $total_venta,
            'saldo_actual' => $total_venta,
            'estado_deuda' => 1,
            'fecha_creacion' => date('Y-m-d H:i:s'),
        ]);
    }

    public function obtenerSaldoPorCliente($id_cliente) {
        $id_cliente = (int) $id_cliente;
        return $this->db
            ->select('IFNULL(SUM(saldo_actual),0) AS saldo_actual', false)
            ->from('deuda')
            ->where('cliente', $id_cliente)
            ->get()
            ->row();
    }

    /**
     * Ventas con saldo pendiente (para abonos). id_ventas enlaza con ventas.id_venta
     */
    public function listarVentasConSaldoPendiente($id_cliente = null) {
        $this->db->select('
            d.id_ventas,
            d.cliente,
            d.total_deuda,
            d.saldo_actual,
            d.estado_deuda,
            v.fecha_venta,
            c.nombres_apellidos_cliente AS cliente_nombre
        ');
        $this->db->from('deuda d');
        $this->db->join('ventas v', 'v.id_venta = d.id_ventas', 'inner');
        $this->db->join('clientes c', 'c.id_cliente = d.cliente', 'inner');
        $this->db->where('d.saldo_actual >', 0);
        if ($id_cliente !== null) {
            $this->db->where('d.cliente', (int) $id_cliente);
        }
        $this->db->where('d.cliente >', 1);
        $this->db->order_by('d.id_ventas', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Registra abono en abonos_deuda y reduce saldo_actual en deuda (transacción externa).
     */
    public function registrarAbono($id_ventas, $monto, $id_usuario) {
        $id_ventas = (int) $id_ventas;
        $monto = (float) $monto;
        $id_usuario = $id_usuario ? (int) $id_usuario : null;

        $deuda = $this->getByVentaId($id_ventas);
        if (!$deuda || $monto <= 0 || $monto > (float) $deuda->saldo_actual) {
            return ['ok' => false, 'mensaje' => 'Monto inválido o saldo insuficiente.'];
        }

        $nuevo = (float) $deuda->saldo_actual - $monto;

        $this->db->insert('abonos_deuda', [
            'id_ventas' => $id_ventas,
            'monto' => $monto,
            'fecha_abono' => date('Y-m-d H:i:s'),
            'id_usuario' => $id_usuario,
        ]);

        $this->db->where('id_ventas', $id_ventas)->update('deuda', [
            'saldo_actual' => $nuevo,
            'estado_deuda' => ($nuevo <= 0.00001) ? 0 : 1,
        ]);

        return ['ok' => true, 'saldo_restante' => $nuevo];
    }
}
