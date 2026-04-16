<?php
$data['page_title'] = 'Abonos a deuda';
$data['page_actions'] =
    '<a href="' . base_url('ClientesControl') . '" class="btn btn-outline-secondary">
        <i class="bi bi-people"></i> Clientes
    </a>';
$data['content'] = ob_get_clean();
ob_start();
?>

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-cash-coin"></i> Registrar abono</h5>
            </div>
            <div class="card-body">
                <form method="post" action="<?= base_url('AbonosControl/guardar') ?>">
                    <div class="mb-3">
                        <label class="form-label">Venta con saldo pendiente</label>
                        <select name="id_ventas" class="form-select" required>
                            <option value="">— Seleccione —</option>
                            <?php if (!empty($ventas_deuda)): ?>
                                <?php foreach ($ventas_deuda as $vd): ?>
                                    <option value="<?= (int) $vd->id_ventas ?>">
                                        #<?= (int) $vd->id_ventas ?> — <?= htmlspecialchars($vd->cliente_nombre) ?>
                                        — Saldo $<?= number_format((float) $vd->saldo_actual, 2) ?>
                                        (<?= !empty($vd->fecha_venta) ? date('d/m/Y', strtotime($vd->fecha_venta)) : '' ?>)
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <?php if (empty($ventas_deuda)): ?>
                            <div class="form-text text-muted">No hay ventas con saldo pendiente.</div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Monto del abono</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" name="monto" class="form-control" min="0.01" step="0.01" required placeholder="0.00">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success" <?= empty($ventas_deuda) ? 'disabled' : '' ?>>
                        <i class="bi bi-check2-circle"></i> Guardar abono
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-list-ul text-primary"></i> Cuentas con saldo</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Venta</th>
                                <th>Cliente</th>
                                <th class="text-end">Saldo</th>
                                <th>Fecha venta</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($ventas_deuda)): ?>
                                <?php foreach ($ventas_deuda as $vd): ?>
                                    <tr>
                                        <td>#<?= (int) $vd->id_ventas ?></td>
                                        <td><?= htmlspecialchars($vd->cliente_nombre) ?></td>
                                        <td class="text-end fw-semibold text-warning">$<?= number_format((float) $vd->saldo_actual, 2) ?></td>
                                        <td><?= !empty($vd->fecha_venta) ? date('d/m/Y H:i', strtotime($vd->fecha_venta)) : '' ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No hay saldos pendientes.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$data['content'] = ob_get_contents();
ob_end_clean();
$this->load->view('layouts/main', $data);
?>
