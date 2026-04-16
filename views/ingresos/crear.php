    <?php
    $data['page_title'] = 'Registrar Ingreso de Mercancía';
    $data['content'] = ob_get_clean();
    ob_start();
    ?>

    <div class="row">
    <div class="col-12">
    <div class="card shadow-sm">

    <div class="card-header bg-primary text-white">
    <h5 class="mb-0">
    <i class="bi bi-arrow-down-circle"></i> Nuevo Ingreso de Productos
    </h5>
    </div>

    <div class="card-body">

    <form method="post" action="<?= base_url('IngresosControl/guardar') ?>" id="formIngreso">

    <!-- ================= INFO ================= -->
    <div class="row mb-4">

    <div class="col-md-6">
    <div class="card bg-light">
    <div class="card-body">
    <h6><i class="bi bi-info-circle text-primary"></i> Información del Ingreso</h6>

    <p class="mb-1"><strong>Fecha:</strong> <?= date('d/m/Y') ?></p>
    <p class="mb-1"><strong>Usuario:</strong> <?= $this->session->userdata('usuario') ?></p>
    <p class="mb-0"><strong>Estado:</strong> <span class="badge bg-success">Activo</span></p>

    </div>
    </div>
    </div>

    <div class="col-md-6">
    <label class="form-label">
    <i class="bi bi-truck"></i> Proveedor *
    </label>

    <select name="proveedor" id="proveedor" class="form-select" required>
    <option value="">Seleccione un proveedor...</option>
    <?php foreach($proveedores as $prov): ?>
    <option value="<?= $prov->id_proveedor ?>">
    <?= $prov->nombre_proveedor ?> (NIT: <?= $prov->nit_proveedor ?>)
    </option>
    <?php endforeach; ?>
    </select>
    </div>

    </div>

    <hr>

    <h6 class="mb-3">
    <i class="bi bi-plus-circle text-success"></i> Agregar Productos
    </h6>

    <div class="row mb-3">

    <div class="col-md-4">
    <label class="form-label">Producto</label>
    <select id="producto" class="form-select">
    <option value="">Seleccione proveedor primero...</option>
    </select>
    </div>

    <div class="col-md-3">
    <label class="form-label">Cantidad</label>
    <input type="number" id="cantidad" class="form-control" min="1">
    </div>

    <div class="col-md-3">
    <label class="form-label">Precio Total Factura</label>
    <div class="input-group">
    <span class="input-group-text">$</span>
    <input type="number" id="precio_total" class="form-control" step="0.01" min="0">
    </div>
    </div>

    <div class="col-md-2">
    <label class="form-label">&nbsp;</label>
    <button type="button" class="btn btn-success w-100" onclick="agregarFila()">
    <i class="bi bi-plus-lg"></i> Agregar
    </button>
    </div>

    </div>

    <!-- ================= TABLA ================= -->
    <div class="table-responsive">
    <table class="table table-bordered table-hover">

    <thead class="table-dark">
    <tr>
    <th>Producto</th>
    <th width="120">Cantidad</th>
    <th width="150">Precio Total</th>
    <th width="150">Valor Unidad</th>
    <th width="100">Acción</th>
    </tr>
    </thead>

    <tbody id="detalle">
    <tr id="emptyRow">
    <td colspan="5" class="text-center text-muted py-4">
    No hay productos agregados
    </td>
    </tr>
    </tbody>

    </table>
    </div>

    <!-- ================= RESUMEN ================= -->
    <div class="row mt-4">
    <div class="col-md-8"></div>

    <div class="col-md-4">
    <div class="card bg-light">
    <div class="card-body">

    <h6>Resumen del Ingreso</h6>

    <div class="d-flex justify-content-between">
    <span>Total productos:</span>
    <strong id="totalProductos">0</strong>
    </div>

    <div class="d-flex justify-content-between">
    <span>Total unidades:</span>
    <strong id="totalUnidades">0</strong>
    </div>

    <hr>

    <div class="d-flex justify-content-between">
    <span>Total valor:</span>
    <strong id="totalValor">$0.00</strong>
    </div>

    </div>
    </div>
    </div>
    </div>

    <div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary" id="btnGuardar" disabled>
    <i class="bi bi-save"></i> Guardar Ingreso
    </button>

    <a href="<?= base_url('MenuControl') ?>" class="btn btn-secondary">
    Volver
    </a>
    </div>

    </form>
    </div>
    </div>
    </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function(){

    let contadorFilas = 0;

    const proveedorSelect = document.getElementById('proveedor');
    const productoSelect  = document.getElementById('producto');
    const precioTotalInput = document.getElementById('precio_total');
    const cantidadInput   = document.getElementById('cantidad');

    let proveedorSinCosto = false;

    /* ================= CARGAR PRODUCTOS ================= */
    proveedorSelect.addEventListener('change', function(){

        let proveedor_id = this.value;

        proveedorSinCosto = (proveedor_id == 1);

        if(proveedorSinCosto){
            precioTotalInput.value = 0;
            precioTotalInput.disabled = true;
        }else{
            precioTotalInput.disabled = false;
            precioTotalInput.value = '';
        }

        if(!proveedor_id){
            productoSelect.innerHTML =
            '<option value="">Seleccione proveedor primero...</option>';
            return;
        }

        fetch("<?= base_url('IngresosControl/productos_por_proveedor') ?>",{
            method:'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:'proveedor_id=' + encodeURIComponent(proveedor_id)
        })
        .then(r=>r.json())
        .then(data=>{

            let opciones = '<option value="">Seleccione producto...</option>';

            data.forEach(p=>{
                opciones += `<option value="${p.id_producto}">
                            ${p.nombre_producto}
                            </option>`;
            });

            productoSelect.innerHTML = opciones;
        });
    });

    /* ================= AGREGAR FILA ================= */
    window.agregarFila = function(){

        if(!productoSelect.value){
            alert("Seleccione un producto");
            return;
        }

        let producto = productoSelect.value;
        let productoText = productoSelect.selectedOptions[0].text;

        let cantidad = parseFloat(cantidadInput.value);
        let precioTotal = proveedorSinCosto ? 0 : precioTotalInput.value;

        if(!cantidad || cantidad <= 0){
            alert("Cantidad inválida");
            return;
        }

        if(!proveedorSinCosto){
            if(precioTotal === "" || parseFloat(precioTotal) <= 0){
                alert("Ingrese el valor total del producto");
                return;
            }
        }

        precioTotal = parseFloat(precioTotal);

        /* ===== CALCULO AUTOMATICO ===== */
        let valorUnitario = cantidad > 0 ? (precioTotal / cantidad) : 0;

        document.getElementById('emptyRow').style.display='none';

        let fila = document.getElementById("detalle").insertRow();

        fila.innerHTML = `
            <td>
                <input type="hidden" name="producto[]" value="${producto}">
                ${productoText}
            </td>
            <td class="text-center">
                <input type="hidden" name="cantidad[]" value="${cantidad}">
                ${cantidad}
            </td>
            <td class="text-center">
                <input type="hidden" name="precio_total[]" value="${precioTotal}">
                ${precioTotal.toFixed(2)}
            </td>
            <td class="text-center">
                <input type="hidden" name="precio_unitario[]" value="${valorUnitario}">
                <strong>${valorUnitario.toFixed(2)}</strong>
            </td>
            <td class="text-center">
                <button type="button"
                    class="btn btn-outline-danger btn-sm"
                    onclick="eliminarFila(this)">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;

        contadorFilas++;
        document.getElementById('btnGuardar').disabled=false;

        actualizarResumen();

        productoSelect.value="";
        cantidadInput.value="";
        precioTotalInput.value="";
    };

    /* ================= ELIMINAR ================= */
    window.eliminarFila=function(btn){

        btn.closest('tr').remove();
        contadorFilas--;

        if(contadorFilas===0){
            document.getElementById('emptyRow').style.display='';
            document.getElementById('btnGuardar').disabled=true;
        }

        actualizarResumen();
    };

    /* ================= RESUMEN ================= */
    function actualizarResumen(){

        let filas=document.querySelectorAll('#detalle tr:not(#emptyRow)');

        let totalProductos=filas.length;
        let totalUnidades=0;
        let totalValor=0;

        filas.forEach(f=>{

            let c=parseFloat(f.querySelector('input[name="cantidad[]"]').value);
            let p=parseFloat(f.querySelector('input[name="precio_total[]"]').value);

            totalUnidades+=c;
            totalValor+=p;
        });

        document.getElementById('totalProductos').textContent=totalProductos;
        document.getElementById('totalUnidades').textContent=totalUnidades;
        document.getElementById('totalValor').textContent='$'+totalValor.toFixed(2);
    }

    });
    </script>

    <?php
    $data['content'] = ob_get_contents();
    ob_end_clean();
    $this->load->view('layouts/main', $data);
    ?>