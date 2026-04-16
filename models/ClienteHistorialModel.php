<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ClienteHistorialModel extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->model('AbonosDeudaModel');
    }

    /**
     * Devuelve:
     * - ventas (cabecera)
     * - detalles por venta (detalle_ventas + productos)
     * - deuda asociada a cada venta (deuda)
     */
    public function obtenerHistorialCliente($id_cliente) {
        $id_cliente = (int) $id_cliente;

        // 1) Todas las ventas del cliente (sin JOIN a deuda: evita filas duplicadas o pérdida de ventas)
        $this->db->where('id_cliente', $id_cliente);
        $this->db->order_by('id_venta', 'DESC');
        $ventasRaw = $this->db->get('ventas')->result();

        if (empty($ventasRaw)) {
            return [
                'ventas' => [],
                'detalles_por_venta' => [],
                'abonos_por_venta' => [],
            ];
        }

        $idsVentas = [];
        foreach ($ventasRaw as $vv) {
            $idsVentas[] = (int) $vv->id_venta;
        }

        // Deuda por venta (mismo cliente)
        $deudaPorVenta = [];
        if (!empty($idsVentas)) {
            $this->db->where_in('id_ventas', $idsVentas);
            $this->db->where('cliente', $id_cliente);
            foreach ($this->db->get('deuda')->result() as $d) {
                $deudaPorVenta[(int) $d->id_ventas] = $d;
            }
        }

        $ventas = [];
        foreach ($ventasRaw as $v) {
            $vid = (int) $v->id_venta;
            $d = $deudaPorVenta[$vid] ?? null;
            $v->deuda_id_ventas = $d ? (int) $d->id_ventas : null;
            $v->estado_deuda = $d ? $d->estado_deuda : null;
            $v->total_deuda = $d ? $d->total_deuda : null;
            $v->saldo_actual = $d ? $d->saldo_actual : null;
            $v->deuda_fecha_creacion = $d ? $d->fecha_creacion : null;
            $ventas[] = $v;
        }

        // 2) Detalle de cada venta
        $this->db->select('
            dv.id_detalle_ventas,
            dv.id_venta,
            dv.producto_vendido,
            p.nombre_producto,
            dv.cantidad_vendida,
            dv.precio_venta,
            dv.estado_detalle_venta
        ');
        $this->db->from('detalle_ventas dv');
        $this->db->join('productos p', 'p.id_producto = dv.producto_vendido', 'left');
        $this->db->where_in('dv.id_venta', $idsVentas);
        $this->db->order_by('dv.id_detalle_ventas', 'ASC');
        $detalles = $this->db->get()->result();

        $detalles_por_venta = [];
        foreach ($detalles as $det) {
            $detalles_por_venta[(int) $det->id_venta][] = $det;
        }

        $abonos = $this->AbonosDeudaModel->listarPorVentas($idsVentas);
        $abonos_por_venta = [];
        foreach ($abonos as $ab) {
            $abonos_por_venta[(int) $ab->id_ventas][] = $ab;
        }

        return [
            'ventas' => $ventas,
            'detalles_por_venta' => $detalles_por_venta,
            'abonos_por_venta' => $abonos_por_venta,
        ];
    }
}

