<?php
$data['page_title'] = 'Registrar Venta';
ob_start();
?>

<div class="row">
<div class="col-12">
<div class="card shadow-sm">

<div class="card-header bg-success text-white">
<h5 class="mb-0">
<i class="bi bi-cart-check"></i> Registrar Venta
</h5>
</div>

<div class="card-body">

<form method="post" action="<?= base_url('Ventas/guardar') ?>" id="formVenta">

<div class="card bg-light mb-3">
<div class="card-body">
<div class="row">
<div class="col-md-4"><strong>Fecha:</strong> <?= date('d/m/Y') ?></div>
<div class="col-md-4"><strong>Usuario:</strong> <?= $this->session->userdata('usuario') ?></div>
<div class="col-md-4"><strong>Estado:</strong> <span class="badge bg-success">Activa</span></div>
</div>
</div>
</div>

<div class="row mb-3">
<div class="col-md-6">
<label class="form-label"><i class="bi bi-person"></i> Cliente</label>
<select name="cliente" class="form-select" required>
<?php foreach($clientes as $cli): ?>
<option value="<?= $cli->id_cliente ?>">
<?= $cli->nombres_apellidos_cliente ?>
</option>
<?php endforeach; ?>
</select>
</div>

<div class="col-md-6">
<label class="form-label"><i class="bi bi-cash-stack"></i> Tipo de pago</label>
<select name="tipo_pago" class="form-select" required id="tipo_pago">
<option value="CONTADO">Contado</option>
<option value="TRASNFERENCIA">Transferencia</option>
<option value="FIADO">Fiado</option>
</select>
</div>
</div>

<hr>

<div class="row align-items-end mb-3">

<div class="col-md-5">
<label class="form-label">Producto</label>
<select id="producto" class="form-select">
<option value="">Seleccione producto...</option>
<?php foreach($productos as $pro): ?>
<option value="<?= $pro->id_producto ?>"
        data-precio="<?= $pro->precio ?>"
        data-stock="<?= $pro->existencia_producto ?>">
<?= $pro->nombre_producto ?>
</option>
<?php endforeach; ?>
</select>
</div>

<div class="col-md-2">
<label class="form-label">Cantidad</label>
<input type="number" id="cantidad" class="form-control" min="1">
</div>

<div class="col-md-3">
<label class="form-label">Precio</label>
<input type="number" id="precio" class="form-control" step="0.01">
</div>

<div class="col-md-2">
<button type="button" class="btn btn-success w-100" onclick="agregarFila()">
<i class="bi bi-plus-lg"></i> Agregar
</button>
</div>

</div>

<div class="table-responsive">
<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
<th>Producto</th>
<th>Cantidad</th>
<th>Precio</th>
<th>Subtotal</th>
<th>Acción</th>
</tr>
</thead>

<tbody id="detalle">
<tr id="emptyRow">
<td colspan="5" class="text-center text-muted">No hay productos agregados</td>
</tr>
</tbody>
</table>
</div>

<div class="row mt-4">
<div class="col-md-8"></div>

<div class="col-md-4">
<div class="card bg-light">
<div class="card-body text-end">

<h6>Total Venta</h6>
<h3 class="text-success fw-bold" id="totalVenta">$0.00</h3>

<input type="hidden" name="total_venta" id="inputTotalVenta" value="0">
<input type="hidden" name="fecha_venta" value="<?= date('Y-m-d H:i:s') ?>">
<input type="hidden" name="estado_venta" value="1">

<!-- 🔥 BLOQUE PAGO -->
<div id="bloquePago" class="mt-3">
<label class="form-label">Con cuánto paga</label>
<input type="number" id="pagoCliente" class="form-control" min="0" step="0.01">

<div class="mt-2">
<h6>Cambio</h6>
<h4 id="cambio" class="text-primary">$0.00</h4>
</div>
</div>

</div>
</div>
</div>
</div>

<div class="mt-4 d-flex gap-2">
<button type="submit" class="btn btn-success" id="btnGuardar" disabled>
<i class="bi bi-save"></i> Guardar Venta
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
// Cargar precio
document.getElementById("producto").addEventListener("change", function() {
    let selected = this.options[this.selectedIndex];
    document.getElementById("precio").value = selected.getAttribute("data-precio") || "";
});

// Cambiar comportamiento según tipo de pago
document.getElementById("tipo_pago").addEventListener("change", manejarTipoPago);

function manejarTipoPago() {
    let tipo = document.getElementById("tipo_pago").value;
    let bloque = document.getElementById("bloquePago");

    if (tipo === "FIADO") {
        bloque.style.display = "none";
        document.getElementById("pagoCliente").value = "";
        document.getElementById("cambio").textContent = "$0.00";
    } else {
        bloque.style.display = "block";
    }

    actualizarTotal();
}

// Agregar producto
function agregarFila() {
    const productoSelect = document.getElementById("producto");
    const cantidadInput = document.getElementById("cantidad");
    const precioInput = document.getElementById("precio");

    let idProducto = productoSelect.value;
    let nombre = productoSelect.options[productoSelect.selectedIndex].text;
    let cantidad = parseInt(cantidadInput.value) || 0;
    let precio = parseFloat(precioInput.value) || 0;
    let stock = parseInt(productoSelect.options[productoSelect.selectedIndex].getAttribute("data-stock")) || 0;

    if (!idProducto) return alert("Seleccione un producto");
    if (cantidad <= 0) return alert("Cantidad inválida");
    if (precio <= 0) return alert("Precio inválido");

    let acumulado = 0;
    document.querySelectorAll("#detalle tr").forEach(tr => {
        let p = tr.querySelector('input[name="producto[]"]');
        let c = tr.querySelector('input[name="cantidad[]"]');
        if (p && p.value == idProducto) acumulado += parseInt(c.value);
    });

    if ((cantidad + acumulado) > stock) {
        return alert("Stock insuficiente. Disponible: " + stock);
    }

    document.getElementById("emptyRow")?.remove();

    let tr = document.createElement("tr");
    tr.innerHTML = `
        <td><input type="hidden" name="producto[]" value="${idProducto}">${nombre}</td>
        <td><input type="hidden" name="cantidad[]" value="${cantidad}">${cantidad}</td>
        <td><input type="hidden" name="precio[]" value="${precio}">$${precio.toFixed(2)}</td>
        <td>$${(cantidad * precio).toFixed(2)}</td>
        <td><button type="button" class="btn btn-danger btn-sm" onclick="eliminarFila(this)">🗑</button></td>
    `;

    document.getElementById("detalle").appendChild(tr);

    productoSelect.value = "";
    cantidadInput.value = "";
    precioInput.value = "";

    actualizarTotal();
}

// Eliminar
function eliminarFila(btn) {
    btn.closest("tr").remove();
    if (document.querySelectorAll("#detalle tr").length === 0) {
        document.getElementById("detalle").innerHTML =
        '<tr id="emptyRow"><td colspan="5">No hay productos agregados</td></tr>';
    }
    actualizarTotal();
}

// Total + cambio
function actualizarTotal() {
    let total = 0;

    document.querySelectorAll("#detalle tr").forEach(tr => {
        let c = tr.querySelector('input[name="cantidad[]"]');
        let p = tr.querySelector('input[name="precio[]"]');
        if (c && p) total += Math.max(0, c.value) * Math.max(0, p.value);
    });

    document.getElementById("totalVenta").textContent = "$" + total.toFixed(2);
    document.getElementById("inputTotalVenta").value = total.toFixed(2);

    calcularCambio();
}

// Cambio
function calcularCambio() {
    let tipo = document.getElementById("tipo_pago").value;
    let total = parseFloat(document.getElementById("inputTotalVenta").value) || 0;
    let pago = parseFloat(document.getElementById("pagoCliente").value) || 0;

    if (tipo === "FIADO") return;

    let cambio = pago - total;

    if (cambio < 0) {
        document.getElementById("cambio").textContent = "Falta: $" + Math.abs(cambio).toFixed(2);
        document.getElementById("cambio").classList.add("text-danger");
    } else {
        document.getElementById("cambio").textContent = "$" + cambio.toFixed(2);
        document.getElementById("cambio").classList.remove("text-danger");
    }

    // Bloqueo botón
    document.getElementById("btnGuardar").disabled = (tipo !== "FIADO" && pago < total) || total <= 0;
}

// Evento pago
document.getElementById("pagoCliente").addEventListener("input", function(){
    calcularCambio();
});

document.addEventListener("DOMContentLoaded", manejarTipoPago);
</script>

<?php
$data['content'] = ob_get_clean();
$this->load->view('layouts/main', $data);
?>