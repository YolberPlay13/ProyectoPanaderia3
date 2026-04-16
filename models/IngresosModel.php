<?php
class IngresosModel extends CI_Model {
    private $table = "ingresos";


    public function getActive() {
        $this->db->where('estado_ingreso', 1);
        return $this->db->get($this->table)->result();
    }

    public function insertIngreso($data) {
        $this->db->insert('ingresos', $data);
        return $this->db->insert_id();
    }

    public function insertDetalle($data) {
        return $this->db->insert('detalle_ingreso', $data);
    }


    

     public function productos_por_proveedor($proveedor_id)
    {
        $this->db->select('
            id_producto,
            nombre_producto,
            proveedor_id
        ');

        $this->db->from('productos');
        $this->db->where('proveedor_id', $proveedor_id);
        $this->db->where('estado_producto', 1);
        $this->db->order_by('nombre_producto','ASC');

        return $this->db->get()->result();
    }
}
