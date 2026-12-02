@if(!$evento->fl_cancelado_eve && in_array(trim(Auth::user()->id_role), ['GUIA', 'ADMIN'], true))
    @if($evento->fl_ativo_eve)
        <form action="{{ route('evento.despublicar', $evento->id_evento_eve) }}" method="post" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-outline-secondary btn-sm">Tirar do ar</button>
        </form>
    @else
        <form action="{{ route('evento.publicar', $evento->id_evento_eve) }}" method="post" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-primary btn-sm">Publicar</button>
        </form>
    @endif
@endif
