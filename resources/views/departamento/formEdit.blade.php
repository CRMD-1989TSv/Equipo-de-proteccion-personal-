<div class="row">
    <div class="col-md-12">
        <form>
                <label for="departamentoNombre" class="mb-3">Nombre del departamento:</label>
                <input type="text" value="{{ $dato->departamentoNombre }}" 
                    placeholder="Escribe el nuevo departamento" class="form-control mb-3" name="departamentoNombre" id="departamentoNombre">
                    
                <label for="departamentoCC" class="mb-3">Numero de Registro:</label>
                <input type="text" value="{{ $dato->departamentoCC }}"
                    placeholder="Departamento centro de costos" class="form-control mb-3" name="departamentoCC" id="departamentoCC">
                    
                <label for="departamentoDescripcion" class="mb-3">Descripción del departamento:</label>
                <input type="text" value="{{ $dato->departamentoDescripcion }}" 
                    placeholder="Descripción" class="form-control mb-3" name="departamentoDescripcion" id="departamentoDescripcion">
                    
                <label for="departamentoArea">Area:</label>
                <select class="form-select mb-3" arial-label="Default select example" name="departamentoArea" 
                    id="departamentoArea">
                    @foreach ($area as $datoAre)
                        <option value="{{ $datoAre->id }}">{{ $datoAre-> areaNombre }}</option>
                    @endforeach
                </select>
                <br>
                <!-- Botón -->
                    <div class="text-center">
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-save"></i> Actualizar
                        </button>
                    </div>
            </div>
        </form>
    </div>
</div>

