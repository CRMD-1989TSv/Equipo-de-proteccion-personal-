
        <div class="row justify-content-center">

            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <label for="empleadoNumero" class="mb-3">Numero:</label>
                        <input type="text" value="{{ $dato->empleadoNumero }}" placeholder="" class="form-control mb-3"
                            name="empleadoNumero" id="empleadoNumero">

                        <label for="empleadoNombre" class="mb-3">Nombre:</label>
                        <input type="text" value="{{ $dato->empleadoNombre }}" placeholder="" class="form-control mb-3"
                            name="empleadoNombre" id="empleadoNombre">

                        <label for="empleadoPuesto" class="mb-3">Puesto:</label>
                        <input type="text" value="{{ $dato->empleadoPuesto }}" placeholder="" class="form-control mb-3"
                            name="empleadoPuesto" id="empleadoPuesto">

                        <label for="empleadoDepartamento" class="mb-3">Departamento:</label>
                        <select class="form-select mb-3" aria-label="Default select example" name="empleadoDepartamento"
                            id="empleadoDepartamento">
                            @foreach ($departamento as $datoDepartamento)
                                <option value="{{ $datoDepartamento->id }}">{{ $datoDepartamento->departamentoNombre }}
                                </option>
                            @endforeach
                        </select>
                        
                        <label for="empleadoArea" class="mb-3">Area:</label>
                        <select class="form-select mb-3" aria-label="Default select example" name="empleadoArea"
                            id="empleadoArea">
                            @foreach ($area as $datoArea)
                                <option value="{{ $datoArea->id }}">{{ $datoArea->areaNombre }}                       
                                </option>
                            @endforeach
                        </select>

                        <label for="empleadoUnidad" class="mb-3">Unidad:</label>
                        <input type="text" value="{{ $dato->empleadoUnidad }}" placeholder="" class="form-control mb-3"
                            name="empleadoUnidad" id="empleadoUnidad">
                        <br>

                        <div class="text-center">
                            <button class="btn btn-success" type="submit">
                             <i class="fa fa-save"></i> Actualizar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
  
