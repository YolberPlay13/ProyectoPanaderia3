<?php
$data['page_title'] = 'Historial de Ingresos';

$data['content'] = ob_get_clean();
ob_start();
?>



    
<div class="card-body">
    <!-- Filtros -->
    <div class="row mb-4">
        <!-- Buscar producto -->
        <div class="col-md-6">
            <div class="input-group shadow-sm">
                <span class="input-group-text" >
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" class="form-control border-0" id="searchProduct" 
                       placeholder="Buscar producto por nombre..." 
                       >
            </div>
        </div>

        

        <!-- Botón limpiar -->
        <div class="col-md-3">
            <button class="btn w-100 shadow-sm" 
                    
                    onclick="clearFilters()">
                <i class="bi bi-arrow-clockwise"></i> Limpiar filtros
            </button>
        </div>
    </div>

    
    
</div>



     <!-- Tabla de Productos -->
<div class="table-responsive shadow-sm rounded">
    <table class="table table-striped table-hover align-middle" id="productosTable">
        <thead class="table-dark text-center">
            <tr>
                <th>#</th>
                <th>Id ingreso</th>
                <th>Producto Ingresado</th>
                <th>cantidad</th>
                <th>precio</th>
                <th>Estado</th>
                <th>Creado</th>
                
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($historial)): ?>
                <?php foreach($historial as $det): ?>
                <tr >
                    <!-- ID -->
                    <td class="text-center">
                        <span class="badge bg-secondary">#<?= $det->id_detalle_ingreso ?></span>
                    </td>

                    <!-- Nombre -->
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 38px; height: 38px;">
                                <i class="bi bi-box"></i>
                            </div>
                            <div>
                                <strong><?= $det->id_ingreso ?></strong><br>
                                
                            </div>
                        </div>
                    </td>

                    <td>
                        <span class="badge bg-info text-dark">
                            <?= $det->nombre_producto ?>
                        </span>
                    </td>
                    

                    <!-- Unidad -->
                    <td class="text-center">
                        <span class="badge bg-light text-dark"><?= $det->cantidad_ingresada; ?></span>
                    </td>

                    <!-- Stock -->
                    <td class="text-center">
                        <span class="badge bg-light text-dark"><?= $det->precio_ingreso; ?></span>
                    </td>

                    <!-- Estado -->
                    <td class="text-center">
                        <?php if($det->estado_detalle_ingreso == 1): ?>
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle"></i> Activo
                            </span>
                        <?php else: ?>
                            <span class="badge bg-secondary">
                                <i class="bi bi-x-circle"></i> Inactivo
                            </span>
                        <?php endif; ?>
                    </td>

                    <!-- Fecha ingreso -->
                     
                    <td class="text-center">
                        <small class="text-muted">
                            <i class="bi bi-calendar-event"></i>
                            <?= $det->fecha_ingreso ?>
                        </small>
                    </td>

                    
<!-- Acciones -->
<td class="text-center">
    <div class="d-flex justify-content-center gap-2">
        <!-- Botón editar -->
        <a href="<?= base_url('ProductosControl/editar/' . $det->id_detalle_ingreso) ?>" 
           class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center shadow-sm"
           style="width:38px; height:38px; background: linear-gradient(135deg, #4dabf7, #1c7ed6); color: #fff;"
           title="Editar producto">
            <i class="bi bi-pencil-fill"></i>
        </a>

        
    </div>
</td>


                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" class="text-center py-5">
                        <div class="text-muted">
                            <i class="bi bi-box display-1 d-block mb-3 opacity-50"></i>
                            <h5>No hay productos registrados</h5>
                            <p>Comienza agregando tu primer producto al inventario.</p>
                            <a href="<?= base_url('ProductosControl/crear') ?>" class="btn btn-primary">
                                <i class="bi bi-plus-lg"></i> Agregar Primer Producto
                            </a>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>






<?php
$data['content'] = ob_get_contents();
ob_end_clean();
$this->load->view('layouts/main', $data);
?>
