<?php
$data['page_title'] = 'Historial de Cliente';
$data['content'] = ob_get_clean();
ob_start();
?>

<div class="card shadow-sm">
    <div class="card-header bg-white">
        <div class="row align-items-center">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-people text-primary"></i> Historial: <?= $cliente->nombres_apellidos_cliente ?>
                </h5>
                <small class="text-muted">
                    ID: <?= str_pad($cliente->id_cliente, 4, '0', STR_PAD_LEFT) ?> | Cédula: <?= $cliente->cedula_cliente ?>
                </small>
            </div>
            <div class="col-auto d-flex gap-2 align-items-center">
                <a href="<?= base_url('ClientesControl') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
                <span class="badge bg-warning fs-6">
                    Saldo actual: $<?= number_format((float)($cliente->saldo_actual ?? 0), 2) ?>
                </span>
            </div>
        </div>
    </div>

    <div class="card-body">
        <?php
        $ventas = $historial['ventas'] ?? [];
        $detallesPorVenta = $historial['detalles_por_venta'] ?? [];
        $abonosPorVenta = $historial['abonos_por_venta'] ?? [];
        ?>

        <?php if (empty($ventas)): ?>
            <div class="text-center py-5">
                <div class="text-muted">
                    <i class="bi bi-cart-x display-1 d-block mb-3 opacity-50"></i>
                    <h5>No hay ventas para este cliente</h5>
                </div>
            </div>
        <?php else: ?>
            <div class="accordion" id="accordionVentasCliente">
                <?php foreach ($ventas as $index => $v): ?>
                    <?php
                    $ventaId = (int) $v->id_venta;
                    $accId = 'vc' . $index . 'v' . $ventaId;
                    $detalles = $detallesPorVenta[$ventaId] ?? [];
                    $saldo = (float) ($v->saldo_actual ?? 0);
                    $tipoPago = strtoupper(trim($v->tipo_pago ?? ''));
                    ?>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading<?= $accId ?>">
                            <button class="accordion-button <?= $index === 0 ? '' : 'collapsed' ?>"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#collapse<?= $accId ?>"
                                    aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>">
                                <div class="d-flex justify-content-between w-100 align-items-center">
                                    <div>
                                        <strong>Venta #<?= $ventaId ?></strong>
                                        <span class="text-muted">
                                            - <?= !empty($v->fecha_venta) ? date('d/m/Y H:i', strtotime($v->fecha_venta)) : '' ?>
                                        </span>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-bold">$<?= number_format((float)$v->total_venta, 2) ?></div>
                                        <div class="small text-muted"><?= $tipoPago ?></div>
                                    </div>
                                </div>
                            </button>
                        </h2>

                        <div id="collapse<?= $accId ?>"
                             class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>"
                             aria-labelledby="heading<?= $accId ?>">
                            <div class="accordion-body">

                                <!-- 🔥 DEUDA CORREGIDA -->
                                <?php
                                $tieneDeudaRegistro = isset($v->deuda_id_ventas) && $v->deuda_id_ventas !== null;
                                if ($tipoPago === 'FIADO' && $tieneDeudaRegistro && $saldo > 0) {
                                    $clase = 'alert-warning';
                                    $estado = 'Activa';
                                } elseif ($tipoPago === 'FIADO' && $tieneDeudaRegistro && $saldo <= 0) {
                                    $clase = 'alert-success';
                                    $estado = 'Pagada';
                                } elseif ($tipoPago === 'FIADO' && !$tieneDeudaRegistro) {
                                    $clase = 'alert-info';
                                    $estado = 'Fiado (sin fila en deuda)';
                                } else {
                                    $clase = 'alert-secondary';
                                    $estado = 'Sin deuda';
                                }
                                ?>

                                <div class="alert <?= $clase ?> mb-3">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <strong>Deuda</strong>
                                            <div class="small">
                                                Estado: <?= $estado ?>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="fw-bold">
                                                Saldo pendiente: $<?= number_format($saldo, 2) ?>
                                            </div>
                                            <div class="small text-muted">
                                                Total: $<?= number_format((float)($v->total_deuda ?? 0), 2) ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Detalle -->
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm align-middle">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Producto</th>
                                                <th width="90">Cantidad</th>
                                                <th width="120">Precio</th>
                                                <th width="140">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($detalles)): ?>
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">Sin detalle</td>
                                                </tr>
                                            <?php else: ?>
                                                <?php foreach ($detalles as $d): ?>
                                                    <?php
                                                    $cantidad = (int) $d->cantidad_vendida;
                                                    $precio = (float) $d->precio_venta;
                                                    $subtotal = $cantidad * $precio;
                                                    ?>
                                                    <tr>
                                                        <td><strong><?= $d->nombre_producto ?></strong></td>
                                                        <td class="text-center"><?= $cantidad ?></td>
                                                        <td class="text-end">$<?= number_format($precio, 2) ?></td>
                                                        <td class="text-end">$<?= number_format($subtotal, 2) ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Abonos -->
                                <div class="mt-3">
                                    <h6 class="mb-2">Abonos</h6>
                                    <?php
                                    $abonosVenta = $abonosPorVenta[$ventaId] ?? [];
                                    ?>
                                    <?php if (empty($abonosVenta)): ?>
                                        <div class="text-muted small">No hay abonos registrados para esta venta.</div>
                                    <?php else: ?>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered align-middle mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Fecha</th>
                                                        <th width="140" class="text-end">Monto</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($abonosVenta as $ab): ?>
                                                        <tr>
                                                            <td><?= !empty($ab->fecha_abono) ? date('d/m/Y H:i', strtotime($ab->fecha_abono)) : '' ?></td>
                                                            <td class="text-end">$<?= number_format((float) $ab->monto, 2) ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>
                                </div>

                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$data['content'] = ob_get_contents();
ob_end_clean();
$this->load->view('layouts/main', $data);
?>