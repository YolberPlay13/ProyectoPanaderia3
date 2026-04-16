<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class IngresosControl extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('IngresosModel');
        $this->load->model('DetalleIngresoModel');
        $this->load->model('ProveedorModel');
        $this->load->model('ProductosModel');
        $this->load->library('session');
    }

    // Mostrar formulario
    public function crear() {
        $data['proveedores'] = $this->ProveedorModel->getProveedoresActivos();
        $data['productos']   = $this->ProductosModel->getProductosActivos();
        
        $this->load->view('ingresos/crear', $data);
    }

    public function productos_por_proveedor()
    {
    $proveedor_id = $this->input->post('proveedor_id');

    if(!$proveedor_id){
        echo json_encode([]);
        return;
    }

    // llamar modelo
    $productos = $this->IngresosModel
                      ->productos_por_proveedor($proveedor_id);

    $respuesta = [];

    foreach($productos as $p){

        /*
        REGLA DE NEGOCIO:
        proveedor 1 = producción propia (sin costo)
        */
        $maneja_costo = ($p->proveedor_id == 1) ? 0 : 1;

        $respuesta[] = [
            'id_producto' => $p->id_producto,
            'nombre_producto' => $p->nombre_producto,
            'maneja_costo' => $maneja_costo
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($respuesta);
    }

    

        public function guardar() {

        $id_usuario = $this->session->userdata('id_usuario');

        $dataIngreso = array(
            'fecha_ingreso'  => date('Y-m-d'),
            'proveedor'      => $this->input->post('proveedor'),
            'estado_ingreso' => 1,
            'id_usuario'     => $id_usuario
        );

        $productos  = $this->input->post('producto') ?? [];
        $cantidades = $this->input->post('cantidad') ?? [];
        $precios    = $this->input->post('precio_unitario') ?? [];

        $this->db->trans_start();

        $id_ingreso = $this->IngresosModel->insertIngreso($dataIngreso);

        if ($id_ingreso) {
            for ($i = 0; $i < count($productos); $i++) {
                $detalle = array(
                    'id_ingreso' => $id_ingreso,
                    'producto_ingresado' => $productos[$i],
                    'cantidad_ingresada' => $cantidades[$i],
                    'precio_ingreso' => floatval($precios[$i]),
                    'estado_detalle_ingreso' => 1
                );

                $this->IngresosModel->insertDetalle($detalle);

                $this->ProductosModel->sumarStock(
                    $productos[$i],
                    $cantidades[$i]
                );
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            $this->session->set_flashdata('error', 'No se pudo guardar el ingreso. Intente de nuevo.');
        } else {
            $this->session->set_flashdata('success', 'Ingreso registrado correctamente.');
        }

        redirect('IngresosControl/crear');
    }

    public function Historial()
    {
    $data['historial'] = $this->DetalleIngresoModel
                              ->obtenerHistorialCompleto();

    $this->load->view('ingresos/historial', $data);
    }
}
