<div class="row justify-content-center">
        
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
            <form action="{{ route('epps.update', $dato->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
    
                    <!-- Número de registro -->
                    <label for="eppEco" class="form-label">No. de Registro:</label>
                    <input type="text" class="form-control mb-3"
                        name="eppEco" id="eppEco"
                        value="{{ old('eppEco', $dato->eppEco) }}"
                        required>

                    <!-- Nombre -->
                    <label for="eppNombre" class="form-label">Nombre:</label>
                    <input type="text" class="form-control mb-3"
                        name="eppNombre" id="eppNombre"
                        value="{{ old('eppNombre', $dato->eppNombre) }}"
                        required>

                    <!-- Talla -->
                    <label for="eppTalla" class="form-label">Talla:</label>
                    <input type="text" class="form-control mb-3" name="eppTalla" id="eppTalla" value="{{ old('eppTalla', $dato->eppTalla) }}" required>

                    <!-- Imagen -->
                    <div class="mb-3">
                        <label for="eppImagen" class="form-label">Imagen:</label>
                        <br>
                        <img src="{{ asset('storage/' . $dato->eppImagen) }}" alt="" style="max-width: 90px; border-radius: 5px;">
                    </div>

                    <!-- Unidades -->
                    <div class="mb-3">
                        <label for="eppUnidades" class="form-label">Unidades:</label>
                        <input type="number" class="form-control mb-3"
                            name="eppUnidades" id="eppUnidades"
                            value="{{ old('eppUnidades', $dato->eppUnidades) }}"
                            min="1" required>
                    </div>

                    <!-- Destino -->
                    <div class="mb-3">
                        <label for="eppDestino" class="form-label">Destinación:</label>
                        <input type="text" class="form-control mb-3"
                            name="eppDestino" id="eppDestino"
                            value="{{ old('eppDestino', $dato->eppDestino) }}"
                            required>
                    </div>

                    <!-- Botón -->
                    <div class="text-center">
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-save"></i> Actualizar
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<script>
    // Mostrar vista previa de la nueva imagen seleccionada
    document.getElementById('eppImagen').addEventListener('change', function (event) {
        const file = event.target.files[0];
        const preview = document.getElementById('previewImagen');
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.src = '';
            preview.style.display = 'none';
        }
    });
</script>
