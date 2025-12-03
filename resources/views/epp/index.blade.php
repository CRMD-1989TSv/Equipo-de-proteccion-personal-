<script src="https://ajax.cloudflare.com/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="70cf02be0b65b144043f4959-|49" defer=""></script>
<link rel="stylesheet"
        type="text/css"href="https://cdn.datatables.net/v/bs4/dt-1.10.16/sc-1.4.3/sl-1.2.4/datatables.min.css" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous" type="70cf02be0b65b144043f4959-text/javascript"></script>
    <script type="70cf02be0b65b144043f4959-text/javascript" src="https://cdn.datatables.net/v/bs4/dt-1.10.16/sc-1.4.3/sl-1.2.4/datatables.min.js"></script>
 
<script type="70cf02be0b65b144043f4959-text/javascript">
    // Inicializar DataTable
    $(document).ready(function() {
        $('#tablaEPP').DataTable({
            pagingType: 'full_numbers',
            pageLength: 10,
            lengthMenu: [10, 20, 30, 100],
            language: {
                search: "Buscar:",
                lengthMenu: "Mostrar _MENU_ EPP",
                zeroRecords: "EPP no encontrado",
                info: "Página _PAGE_ de _PAGES_",
                infoEmpty: "No hay EPP disponible",
                infoFiltered: "(filtrado de _MAX_ EPP en total)",
                paginate: {
                    first: "<i class='fa fa-angle-double-left'></i>",
                    last: "<i class='fa fa-angle-double-right'></i>",
                    previous: "<i class='fa fa-angle-left'></i>",
                    next: "<i class='fa fa-angle-right'></i>"
                }
            }
        });

                // 🔹 ALERTA AUTOMÁTICA SI HAY EPPs CON BAJAS UNIDADES
            @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'superAdmin']))
                @php
                    $lowStock = $epps->where('eppUnidades', '<', 5);
                @endphp
                @if($lowStock->count() > 0)
                    alert('🚨 Algunos Equipos de Proteccion tienen menos de 5 unidades disponibles. Por favor, reabastece el inventario.');
                @endif
            @endif
            });

</script>

<div class="row">
    <div class="col-md-12">
        <div class="card border-secondary mb-3">
            <div class="card-header" style="background-color: #157ad9ff; color: white;"> {{ __('EPP') }}</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tablaEPP" class="table table-striped custom-table">
                        <thead>
                            <tr class="text-center" style="background-color: #1083e7ff; color: white;">
                                <th>No. Registro</th>
                                <th>Nombre</th>
                                <th>Talla</th>
                                <th>Imagen</th>
                                <th>Unidades</th>
                                <th>Destinacion</th>
                                <th>Editar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($epps as $dato)
                                <tr>
                                    <td>{{ $dato->eppEco }}</td>
                                    <td>{{ $dato->eppNombre }}</td>
                                    <td>{{ $dato->eppTalla }}</td>

                                    <td>
                                        <img src="{{ asset('storage/' . $dato->eppImagen) }}" alt="Imagen EPP" style="max-width: 90px; border-radius: 5px;">
                                    </td>

                                    <td>{{ $dato->eppUnidades }}</td>
                                    <td>{{ $dato->eppDestino }}</td>
                                    <td>
                                        <div class="container1">
                                            <a class="btn btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#modalV{{ $dato->id }}">
                                                <i class="fa-solid fa-pen-to-square" style="color: #163edfff;"></i></a>
                                        </div>
                                        <br>

                                        <form action="{{ url('epps/' . $dato->id) }}" method="post" class="text-center">
                                            @csrf
                                            {{method_field('DELETE') }}
                                            <input type="submit" onclick="return confirm('¿Estás seguro de eliminar este EPP?')"
                                                value="Eliminar">
                                        </form>

                                        <!-- Modal de edición -->
                                        <div class="modal fade" id="modalV{{ $dato->id }}" tabindex="-1"
                                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h1 class="modal-title fs-5" id="exampleModalLabel">
                                                            Editar información de
                                                            <strong>{{ $dato->eppNombre }}</strong>
                                                        </h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        @include('epp.edit')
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
