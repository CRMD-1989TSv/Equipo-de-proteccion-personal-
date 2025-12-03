@extends('layouts.app')
@section('content')

<script src="https://ajax.cloudflare.com/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="70cf02be0b65b144043f4959-|49" defer=""></script>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.10.16/sc-1.4.3/sl-1.2.4/datatables.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous" type="70cf02be0b65b144043f4959-text/javascript"></script>
<script type="70cf02be0b65b144043f4959-text/javascript" src="https://cdn.datatables.net/v/bs4/dt-1.10.16/sc-1.4.3/sl-1.2.4/datatables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.7.1/css/buttons.dataTables.min.css">

<link href="{{ asset('/css/valeCombustible.css') }}" rel="stylesheet">

<script type="70cf02be0b65b144043f4959-text/javascript">
    $(document).ready(function() {
        var table = $('#valeTable').DataTable({
            pagingType: 'full_numbers',
            pageLength: 10,
            lengthMenu: [10, 20, 30, 100],
            "language": {
                "search": "Buscar&nbsp;:",
                "lengthMenu": "Mostrar _MENU_ vales",
                "zeroRecords": "Vale No Encontrado",
                "info": "Página _PAGE_ de _PAGES_",
                "infoEmpty": "No hay vales disponibles",
                "infoFiltered": "(filtrado de _MAX_ vales de combustible)",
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
                },
            },
            columnDefs: [{
                type: 'date',
                targets: 0
            }],
            order: [
                [0, 'desc']
            ]
        });
        table.on('order.dt search.dt', function() {
            table.rows({
                filter: 'applied'
            }).nodes().each(function(cell, i) {
                var data = table.row(cell).data();
                if (data[6] == 'Pendiente') {
                    table.row(cell).remove();
                    table.row.add(data).draw(false);
                }
            });
        }).draw();
    });
</script>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div>
                <div>
                    <div class="table-responsive">
                        <table id="valeTable" class="table table-striped table-bordered" cellspacing="1" width="100%">
                            <thead style="background-color: #1fa5ffff; color: white;">
                                <th class="text-center">Fecha</th>
                                <th class="text-center">Solicitante</th>
                                <th class="text-center">Area</th>
                                <th class="text-center">EPP</th>
                                <th class="text-center">Unidad</th>
                                <th class="text-center">Estado</th>

                            </thead>
                            <tbody>
                                @foreach ($vale as $datoSolicitante)
                                <tr>
                                    <td class="text-center">{{ $datoSolicitante->valeFecha }}</td>
                                    <td class="text">{{ $datoSolicitante->valeSolicitante }}</td>
                                    <td class="text">
                                        @foreach ($area as $datoArea)
                                            @if ($datoSolicitante->valeArea == $datoArea->id)
                                                {{ $datoArea->areaNombre }}
                                            @endif
                                        @endforeach
                                    </td>

                                    <td class="text-center">{{ $datoSolicitante->valeEnombre }}</td>
                                    <td class="text-center">{{ $datoSolicitante->valeUnidad }}</td>
                                    <td class="d-flex justify-content-center">
                                        @if ($datoSolicitante->valeEstado == 'Pendiente')
                                        <a class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal{{$datoSolicitante->id}}"><i class="fas fa-hourglass-half"></i></a>
                                   
                                        <!-- Modal Pendiente-->
                                        <div class="modal fade" id="modal{{$datoSolicitante->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel"><strong>Estado del Vale</strong></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        @include('valeEquipo.edit')
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif

                                        @if ($datoSolicitante->valeEstado == 'Aceptado')
                                        <a class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAceptado{{$datoSolicitante->id}}"><i class="fas fa-check-circle"></i></a>
                                        @endif

                                        @if ($datoSolicitante->valeEstado == 'Rechazado')
                                        <a class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalRechazado{{$datoSolicitante->id}}"><i class="fas fa-window-close"></i></a>
                                        @endif
                                    </td>
                                </tr>

                                <!-- Modal Rechazado -->
                                @if ($datoSolicitante->valeEstado == 'Rechazado')
                                <div class="modal fade" id="modalRechazado{{$datoSolicitante->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel"><strong>Estado del Vale</strong></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                @include('valeEquipo.edit')
                                                <a class="btn btn-danger"> La solicitud de EPP ha sido rechazado por: {{$datoSolicitante->valeCantidad}}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <!-- Modal Aceptado -->
                                @if ($datoSolicitante->valeEstado == 'Aceptado')
                                <div class="modal fade" id="modalAceptado{{$datoSolicitante->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title-center" id="exampleModalLabel"><strong>Estado del Vale</strong></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body ">
                                                @include('valeEquipo.edit')
                                                <a class="btn btn-success">  La solicitud de EPP ha sido aceptado por: {{$datoSolicitante->valeCantidad}}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection