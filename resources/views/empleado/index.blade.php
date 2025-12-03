<script src="https://ajax.cloudflare.com/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="70cf02be0b65b144043f4959-|49" defer=""></script>
<link rel="stylesheet"
        type="text/css"href="https://cdn.datatables.net/v/bs4/dt-1.10.16/sc-1.4.3/sl-1.2.4/datatables.min.css" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous" type="70cf02be0b65b144043f4959-text/javascript"></script>
    <script type="70cf02be0b65b144043f4959-text/javascript" src="https://cdn.datatables.net/v/bs4/dt-1.10.16/sc-1.4.3/sl-1.2.4/datatables.min.js"></script>

    <script type="70cf02be0b65b144043f4959-text/javascript">
    $(document).ready(function() {
        var table1 = $('#tablaEmpleado').DataTable({
            pagingType: 'full_numbers',
            pageLength: 10,
            lengthMenu: [10, 20, 30, 100],
            "language": {
                "search": "Buscar:",
                "lengthMenu": "Mostrar _MENU_ Empleados",
                "zeroRecords": "Empleado no encontrado",
                "info": "Página _PAGE_ de _PAGES_",
                "infoEmpty": "No hay empleado disponibles",
                "infoFiltered": "(filtrado de _MAX_ Empleado  en total)",
                "paginate": {
                    "first": "<i class='fa fa-angle-double-left'></i>",
                    "last": "<i class='fa fa-angle-double-right'></i>",
                    "previous": "<i class='fa fa-angle-left'></i>",
                    "next": "<i class='fa fa-angle-right'></i>"
                },
                select: {
                    rows: {
                        _: ""
                    }
                }
            }
        })
    });
</script>

<div class="row">
    <div class="col-md-12">
        <div class="card border-secondary mb-3">
            <div class="card-header"style="background-color: #1f93ffff; color: white;">{{ __('Empleados') }}</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tablaEmpleado" class="table table-striped custom-table">
                        <thead>
                            <tr class="text-center" style="background-color: #1f93ffff; color: white;">
                                <th>Numero</th>
                                <th>Nombre</th>
                                <th>Puesto</th>
                                <th>Departamento</th>
                                <th>Area</th>
                                <th>Unidad</th>
                                <th>Editar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($empleado as $dato)
                                <tr>
                                    <td>{{ $dato->empleadoNumero }}</td>
                                    <td>{{ $dato->empleadoNombre }}</td>
                                    <td>{{ $dato->empleadoPuesto }}</td>
                                    <td>
                                        @foreach ($departamento as $datoDepartamento)
                                            @if ($dato->empleadoDepartamento == $datoDepartamento->id)
                                                {{ $datoDepartamento->departamentoNombre }}
                                            @endif
                                        @endforeach
                                    </td>
                                    <td>
                                        @foreach ($area as $datoArea)
                                            @if ($dato->empleadoArea == $datoArea->id)
                                                {{ $datoArea->areaNombre }}
                                            @endif
                                        @endforeach
                                    </td>
                                    <td>{{ $dato->empleadoUnidad }}</td>
                                    
                                    <td>
                                        <div class="container1">
                                            <a class="btn btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#modalX{{ $dato->id }}">
                                                <i class="fa-solid fa-user-pen"
                                                    style="color: #163edfff;"></i></a>

                                        </div>
                                        <style>
                                            .container1 {
                                                display: flex;
                                                justify-content: center;
                                                /* Centra horizontalmente */
                                                align-items: center;
                                                /* Centra verticalmente */

                                            }
                                        </style>
                                        <br>
                                        <form action="{{ url('empleado/' . $dato->id) }}" method="post" class="text-center">
                                            @csrf
                                            {{method_field('DELETE') }}
                                            <input type="submit" onclick="return confirm('¿Estás seguro de eliminar este Empleado?')"
                                                value="Eliminar">
                                        </form>

                                        <div class="modal fade" id="modalX{{ $dato->id }}" tabindex="-1"
                                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Editar
                                                            informacion de <strong> {{ $dato->empleadoNombre }}
                                                            </strong>
                                                        </h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        @include('empleado.edit')
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
