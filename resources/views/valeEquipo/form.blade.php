<link href="{{ asset('/css/valeFormulario.css') }}" rel="stylesheet">

<div class="container">
    <img src="/img/ipletrasblco.png" alt="Logo" class="logo-image">
    <br>
    <div class="row justify-content-center mt-3">
        <link rel="stylesheet" href="estilos.css">

        <!-- 🔹 FORMULARIO INICIO -->
        <form action="{{ route('valeEquipo.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <fieldset>
                <h4>Solicitante</h4>
                <hr>

                <div class="col-mt-12">
                    <div class="row">
                        <div class="col-md-2">
                            <label for="valeNumero" class="form-label">No. empleado:</label>
                            <input type="number" class="form-control" id="valeNumero" name="valeNumero" required>
                        </div>

                        <div class="col-md-6">
                            <label for="valeSolicitante" class="form-label">Solicitante:</label>
                            <input type="text" class="form-control" name="valeSolicitante" id="valeSolicitante" readonly required>
                        </div>

                        <div class="col-md-4">
                            <label for="valeFecha" class="form-label">Fecha:</label>
                            <input type="date" class="form-control" value="{{ $fechaActual->format('Y-m-d') }}" id="valeFecha" name="valeFecha" readonly required>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-4">
                            <label for="valePuesto">Puesto:</label>
                            <input type="text" class="form-control" name="valePuesto" id="valePuesto" readonly required>
                        </div>

                        <div class="col-md-4">
                            <label for="valeArea">Área:</label>
                            <select class="form-select" name="valeArea" id="valeArea">
                                @foreach ($area as $dato)
                                    <option value="{{ $dato->id }}">{{ $dato->areaNombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="valeUnidad">Unidad:</label>
                            <input type="text" class="form-control" name="valeUnidad" id="valeUnidad" readonly required>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <h5>Datos del EPP</h5>
                    <hr>

                    <div class="col-md-2">
                        <label for="valeNumeroepp" class="form-label">No. económico:</label>
                        <input type="number" class="form-control" name="valeNumeroepp" id="valeNumeroepp" required>
                    </div>

                    <div class="col-md-5">
                        <label for="valeEnombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" name="valeEnombre" id="valeEnombre" readonly required>
                    </div>

                    <div class="col-md-3">
                        <label for="valeTalla" class="form-label">Talla:</label>
                        <input type="text" class="form-control" name="valeTalla" id="valeTalla" required>
                    </div>

                    <div class="col-md-2">
                        <label for="valeUnidades" class="form-label">Unidades:</label>
                        <input type="text" class="form-control" name="valeUnidades" id="valeUnidades" required>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-3">
                            <label for="valeImagen" class="form-label">Imagen:</label>
                            <input type="file" class="form-control" name="valeImagen" id="valeImagen" accept="image/*" required>
                        </div>

                        <div class="col-md-5">
                            <label for="valeMotivo" class="form-label">Motivo:</label>
                            <input type="text" class="form-control" name="valeMotivo" id="valeMotivo" required>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="mb-3 text-center mt-3">
                    <button type="submit" class="btn btn-success">Solicitar</button>
                </div>
                
            </fieldset>
        </form>
        <!-- 🔹 FORMULARIO FIN -->
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {

    // 🔹 BÚSQUEDA DE EMPLEADO
    $('#valeNumero').on('keyup', function() {
        let query = $(this).val();

        if (query.length >= 3) {
            $.ajax({
                url: "{{ route('empleado.fetchEmp') }}",
                method: "GET",
                data: { query: query },
                dataType: "json",
                success: function(data) {
                    if (data.valeSolicitante) {
                        $('#valeSolicitante').val(data.valeSolicitante);
                        $('#valePuesto').val(data.valePuesto);
                        $('#valeArea').val(data.valeArea);
                        $('#valeUnidad').val(data.valeUnidad);
                    } else {
                        $('#valeSolicitante, #valePuesto, #valeArea, #valeUnidad').val('');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error AJAX (Empleado):", error);
                }
            });
        } else {
            $('#valeSolicitante, #valePuesto, #valeArea, #valeUnidad').val('');
        }
    });


    // 🔹 BÚSQUEDA DE EPP (solo nombre)
    $('#valeNumeroepp').on('keyup', function() {
        let query = $(this).val();

        if (query.length >= 2) {
            $.ajax({
                url: "{{ route('epps.fetchEpp') }}",
                method: "GET",
                data: { query: query },
                dataType: "json",
                success: function(data) {
                    if (data.valeEnombre) {
                        $('#valeEnombre').val(data.valeEnombre);
                    } else {
                        $('#valeEnombre').val('');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error AJAX (EPP):", error);
                }
            });
        } else {
            $('#valeEnombre').val('');
        }
    });

});
</script>
