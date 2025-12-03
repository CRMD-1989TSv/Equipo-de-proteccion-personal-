<link href="{{ asset('/css/valeModals.css') }}" rel="stylesheet">

<!-- 🔹 FORMULARIO INICIO -->
 <form action="{{ route('valeEquipo.update', ['id' => $datoSolicitante->id]) }}" method="POST" enctype="multipart/form-data">
    @csrf 

    <div class="row justify-content-end">
        <div class="col-md-4 text-center">
            <div class="image-container">
                <img src="/img/ipletrasblco.png" alt="Logo">
            </div>
        </div>
    </div>
    
    <div class="col-md-12">
        <h5> Solicitante </h5>
        <hr>

        <div class="row">
            <div class="col-md-2">
                <label for="valeNumero" class="form-label">N. Empleado:</label>
                <input type="number" value="{{ $datoSolicitante->valeNumero }}" class="form-control" id="valeNumero" name="valeNumero" readonly>
            </div>
            <div class="col-md-6">
                <label for="valeSolicitante" class="form-label">Solicitante:</label>
                <input type="text" value="{{ $datoSolicitante->valeSolicitante }}" class="form-control" id="valeSolicitante" name="valeSolicitante" readonly>
            </div>
            <div class="col-md-4">
                <label for="valeFecha" class="form-label">Fecha:</label>
                <input type="date" value="{{ $datoSolicitante->valeFecha }}" class="form-control" id="valeFecha" name="valeFecha" readonly>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-4">
                <label for="valePuesto" class="form-label">Puesto:</label>
                <input type="text" value="{{ $datoSolicitante->valePuesto }}" class="form-control" id="valePuesto" name="valePuesto" readonly>
            </div>
            <div class="col-md-4">
                <label for="valeArea" class="form-label">Área:</label>
                <input type="text" value="{{ $datoSolicitante->valeArea }}" class="form-control" id="valeArea" name="valeArea" readonly>
            </div>
            <div class="col-md-4">
                <label for="valeUnidad" class="form-label">Unidad:</label>
                <input type="text" value="{{ $datoSolicitante->valeUnidad }}" class="form-control" id="valeUnidad" name="valeUnidad" readonly>
            </div>
        </div>
    </div>

    <hr>

    <div class="row mt-4">
        <h5>Datos de EPP</h5>
        <hr>
        <div class="col-md-2">
            <label for="valeNumeroepp" class="form-label">N. Registro:</label>
            <input type="number" value="{{ $datoSolicitante->valeNumeroepp }}" class="form-control" id="valeNumeroepp" name="valeNumeroepp" readonly>
        </div>
        <div class="col-md-5">
            <label for="valeEnombre" class="form-label">Nombre del EPP:</label>
            <input type="text" value="{{ $datoSolicitante->valeEnombre }}" class="form-control" id="valeEnombre" name="valeEnombre" readonly>
        </div>
        <div class="col-md-2">
            <label for="valeTalla" class="form-label">Talla:</label>
            <input type="text" value="{{ $datoSolicitante->valeTalla }}" class="form-control" id="valeTalla" name="valeTalla" readonly>
        </div>
        <div class="col-md-3">
            <label for="valeUnidades" class="form-label">Unidades:</label>
            <input type="number" value="{{ $datoSolicitante->valeUnidades }}" class="form-control" id="valeUnidades" name="valeUnidades" readonly>
        </div>

        <div class="col-md-4 mt-3">
            <label for="valeImagen" class="form-label">Imagen del EPP:</label><br>
            <img src="{{ asset('storage/' . $datoSolicitante->valeImagen) }}" alt="" style="max-width: 100px; border-radius: 15px;">
        </div>

        <div class="col-md-6 mt-3">
            <label for="valeMotivo" class="form-label">Motivo:</label>
            <textarea class="form-control" id="valeMotivo" name="valeMotivo" rows="2" readonly>{{ $datoSolicitante->valeMotivo }}</textarea>
        </div>
    </div>
    <hr>

    <div class="row text-center">
        @if ($datoSolicitante->valeEstado == 'Pendiente')

        <div class="col-md-12 mt-4">
            @if (auth()->check() && (auth()->user()->role == 'superAdmin' || auth()->user()->role == 'admin'))
                <div>
                    <input type="radio" id="aceptarRadio" checked name="valeEstado" value="Aceptado" data-vale-id="{{ $datoSolicitante->id }}">
                    <label for="aceptarRadio" class="btn btn-primary">Aceptar</label>
                    <input type="radio" id="rechazarRadio" name="valeEstado" value="Rechazado" data-vale-id="{{ $datoSolicitante->id }}">
                    <label for="rechazarRadio" class="btn btn-danger">Rechazar</label>
                </div>
        </div>
        <br>
                <div class="text-center text-primary mt-4">
                    <button id="btnConfirmar" class="btn btn-success">Confirmar</button>
                </div>
            @endif
            <!-- Mensaje de confirmación -->
            <div class="col-md-12 mt-3">
                <div id="mensajeConfirmacion" style="display: none;"></div>
            </div>
        @endif
    </div>
    
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $("#btnConfirmar").on("click", function() {
            var nuevoEstado = $('input[name="valeEstado"]:checked').val();
            var valeId = $("input[name='valeEstado']:checked").data("vale-id");

            $.ajax({
                type: "POST",
                url: "{{ route('valeEquipo.update', ['id' => ':valeId']) }}".replace(':valeId', valeId),
                data: {
                    _token: "{{ csrf_token() }}",
                    _method: "PUT",
                    valeEstado: nuevoEstado
                },
                success: function(response) {
                    if (response === 'Aceptado') {
                        $("#mensajeConfirmacion").html("El vale fue aceptado").addClass(
                            "alert alert-success").show();
                    } else if (response === 'Rechazado') {
                        $("#mensajeConfirmacion").html("El vale fue rechazado").addClass(
                            "alert alert-danger").show();
                    }
                },
            });
        });
    });
</script>
</form> 

