<?php
$data['page_title'] = 'Historial de Salidas (Ventas)';
$data['content'] = ob_get_clean();
ob_start();
?>

<div class="card-body">
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="input-group shadow-sm">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control border-0" id="searchProduct" placeholder="Buscar producto por nombre...">
            </div>
        </div>
        <div class="col-md-3">
            <button class="btn w-100 shadow-sm" onclick="clearFilters()">
                <i class="bi bi-arrow-clockwise"></i> Limpiar filtros
            </button>
        </div>
    </div>
</div>

<div class="table-responsive shadow-sm rounded">
    <table class="table table-striped table-hover align-middle" id="productosTable">
        <thead class="table-dark text-center">
            <tr>
                <th>#</th>
                <th>Id Venta</th>
                <th>Producto Vendido</th>
                <th>Cliente</th>
                <th>Cantidad</th>
                <th>Precio unit.</th>
                <th>Subtotal línea</th>
                <th>Total venta</th>
                <th>Tipo Pago</th>
                <th>Fecha</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($historial)): ?>
                <?php foreach($historial as $det): ?>
                <tr>
                    <td class="text-center">
                        <span class="badge bg-secondary">#<?= $det->id_detalle_ventas ?></span>
                    </td>
                    <td>
                        <span class="badge bg-primary">#<?= $det->id_venta ?></span>
                    </td>
                    <td>
                        <span class="badge bg-info text-dark"><?= $det->nombre_producto ?></span>
                    </td>
                    <td>
                        <small><?= $det->cliente_nombre ?? '—' ?></small>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-light text-dark"><?= $det->cantidad_vendida ?></span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-light text-dark">$<?= number_format((float) $det->precio_venta, 2) ?></span>
                    </td>
                    <?php
                    $subtotalLinea = (float) $det->cantidad_vendida * (float) $det->precio_venta;
                    ?>
                    <td class="text-center">
                        <span class="badge bg-info text-dark">$<?= number_format($subtotalLinea, 2) ?></span>
                    </td>
                    <td class="text-center">
                        <span class="fw-semibold text-success">$<?= number_format((float) ($det->total_venta ?? 0), 2) ?></span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-secondary"><?= htmlspecialchars($det->tipo_pago ?? '') ?></span>
                    </td>
                    <td class="text-center">
                        <small class="text-muted">
                            <i class="bi bi-calendar-event"></i> <?= $det->fecha_venta ?>
                        </small>
                    </td>
                    <td class="text-center">
                        <?php if($det->estado_detalle_venta == 1): ?>
                            <span class="badge bg-success"><i class="bi bi-check-circle"></i> Activo</span>
                        <?php else: ?>
                            <span class="badge bg-secondary"><i class="bi bi-x-circle"></i> Inactivo</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="11" class="text-center py-5">
                        <div class="text-muted">
                            <i class="bi bi-cart-x display-1 d-block mb-3 opacity-50"></i>
                            <h5>No hay ventas registradas</h5>
                            <p>Comienza registrando tu primera venta.</p>
                            <a href="<?= base_url('Ventas/index') ?>" class="btn btn-success">
                                <i class="bi bi-cart-plus"></i> Registrar Venta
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
