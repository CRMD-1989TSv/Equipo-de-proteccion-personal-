<script src="resources/js/error.js"></script>
<div class="row">
    <div class="col-md-12">
        <div class="card ">
            <div class="card-header mb-3 " style="background-color: #1fb1ffff; color: white;">Registro Empleado</div>
            <div class="card-body">
               
                <form>
                    <div>
                        <label for="empleadoNumero" class="form-label" style="text-align: left;">Número:</label>
                        <input type="text" class="form-control" name="empleadoNumero" id="empleadoNumero" placeholder="" pattern="\d+" title="Solo se permiten números"required>
                    </div>
                    <br>
                    <div >
                        <label for="empleadoNombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" name="empleadoNombre" id="empleadoNombre" placeholder=""required>
                    </div>
                    <div >
                        <br>
                        <label for="empleadoPuesto" class="form-label">Puesto:</label>
                        <input type="text" class="form-control" name="empleadoPuesto" id="empleadoPuesto" placeholder=""required>
                    </div>
                    <br>
                    <div >
                        <label for="empleadoDepartamento" class="form-label">Departamento:</label>
                        <select class="form-select" aria-label="Default select example" name="empleadoDepartamento" id="empleadoDepartamento"required>
                            @foreach ($departamento as $dato)
                                <option value="{{ $dato->id }}">{{ $dato->departamentoNombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <br>
                    <div >
                        <label for="empleadoArea" class="form-label">Area:</label>
                        <select class="form-select" aria-label="Default select example" name="empleadoArea" id="empleadoArea"required>
                            @foreach ($area as $dato)
                                <option value="{{ $dato->id }}">{{ $dato->areaNombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <br>
                    <div>
                        <br>
                        <label for="empleadoUnidad" class="form-label">Unidad:</label>
                        <input type="text" class="form-control" name="empleadoUnidad" id="empleadoUnidad" placeholder=""required>
                    </div>
                    <br>
                    <div class="mb-3 text-center">
                        <br>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
