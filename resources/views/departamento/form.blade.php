<div class="row">
    <div class="col-md-12">
        <div class="card ">
            <div class="card-header mb-3"  style="background-color: #1f93ffff; color: white; ">{{ __('Registro Departamento') }}</div>
            <div class="card-body">

                <form>
                    <div>
                        <label for="departamentoNombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" name="departamentoNombre" id="departamentoNombre"
                            placeholder=""required>
                    </div> 
                    <br>
                    <div>
                        <label for="departamentoCC" class="form-label">Numero de Registro:</label>
                        <input type="text" class="form-control" name="departamentoCC" id="departamentoCC" placeholder=""pattern="\d+" title="Solo se permiten números"required>
                    </div>
                    <br>
                    <div >
                        <label for="departamentoDescripcion" class="form-label">Descripción :</label>
                        <input type="text" class="form-control" name="departamentoDescripcion" id="departamentoDescripcion"
                            placeholder=""required>
                    </div> 
                    <br>
                    <div>
                        <label for="departamentoArea" class="form-label">Área:</label>
                        <select class="form-select" aria-label="Default select example"name="departamentoArea" id="departamentoArea">
                            @foreach ($area as $dato)
                                <option value="{{ $dato->id }}">{{ $dato->areaNombre }}</option>
                            @endforeach
                        </select>
                    </div>
                        <br>
                    <div class="mb-3 text-center">
                        <button type="submit" class="btn btn-primary">Guardar </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
