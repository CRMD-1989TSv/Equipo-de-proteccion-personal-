<form action="{{url('/valeEquipo/'.$datoSolicitante->id) }}" method="post">
    @csrf
    {{ method_field('PATCH') }}
    @include('valeEquipo.formEdit')
</form>