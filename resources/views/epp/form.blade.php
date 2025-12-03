<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header mb-3" style="background-color: #1f8bffff; color: white;">
                Registro De EPP
            </div>
            <div class="card-body">
                <!-- 🔹 IMPORTANTE: agregar action, method y enctype -->
                <form action="{{ route('epps.store') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div>
                        <label for="eppEco" class="form-label">Número de registro:</label>
                        <input type="text" class="form-control" name="eppEco" id="eppEco"
                            placeholder="" pattern="\d+" title="Solo se permiten números" required>
                    </div>
                    <br>

                    <div>
                        <label for="eppNombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" name="eppNombre" id="eppNombre" placeholder="" required>
                    </div>
                    <br>

                    <div>
                        <label for="eppTalla" class="form-label">Talla:</label>
                        <input type="text" class="form-control" name="eppTalla" id="eppTalla" placeholder="" required>
                    </div>
                    <br>

                    <div>
                        <label for="eppImagen" class="form-label">Imagen:</label>
                        <input type="file" class="form-control" name="eppImagen" id="eppImagen" accept="image/*" required>
                        
                        <!-- Vista previa de la imagen seleccionada -->

                        <div id="previewContainer" style="margin-top:10px;">
                            <img id="previewImagen" src="" alt="Vista previa"
                                style="max-width: 200px; display: none; border-radius: 8px;">
                        </div>
                    </div>
                    <br>

                    <div>
                        <label for="eppUnidades" class="form-label">Unidades:</label>
                        <select class="form-select" name="eppUnidades" id="eppUnidades" required>
                            <option value="">Selecciona Cantidad de Unidades</option>
                        </select>
                        <br>

                        <div>
                            <label for="eppDestino" class="form-label">Destinación:</label>
                            <input type="text" class="form-control" name="eppDestino" id="eppDestino"
                                placeholder="" required>
                        </div>
                    </div>
                    <br>

                    <div class="mb-3 text-center">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script>
    // Generar opciones de unidades
    var select = document.getElementById("eppUnidades");
    for (var i = 1; i <= 100; i++) {
        var option = document.createElement("option");
        option.value = i;
        option.textContent = i;
        select.appendChild(option);
    }

    // Vista previa de imagen seleccionada
    document.getElementById('eppImagen').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('previewImagen');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            preview.src = '';
            preview.style.display = 'none';
        }
    });
</script>
