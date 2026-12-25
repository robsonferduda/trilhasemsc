@php
    $resumo = $praia->resumoBalneabilidade();
    $pontos = $praia->balneabilidadePontos;
    $coleta = $praia->dataColetaBalneabilidade();
@endphp
<aside class="praia-balneabilidade {{ $resumo['classe'] }}">
    <p class="praia-balneabilidade-kicker">Balneabilidade</p>
    <h2>{{ $resumo['rotulo'] }}</h2>
    @if($pontos->count())
        <ul>
            @foreach($pontos as $ponto)
                <li>
                    <strong>{{ $ponto->nm_ponto_pba }}</strong>
                    <span>{{ $ponto->rotuloCondicao() }}</span>
                    @if($ponto->ds_localizacao_pba)
                        <small>{{ $ponto->ds_localizacao_pba }}</small>
                    @endif
                </li>
            @endforeach
        </ul>
    @elseif($resumo['codigo'] === 'sem-ponto')
        <p>O IMA-SC não monitora um ponto de coleta nesta praia. A condição da água para banho deve ser conferida no relatório oficial quando houver ponto próximo.</p>
    @else
        <p>A classificação desta praia ainda não foi atualizada neste site. Consulte o relatório atual do IMA-SC.</p>
    @endif
    <p class="praia-balneabilidade-fonte">
        Fonte:
        <a href="{{ config('balneabilidade.fonte_url') }}" target="_blank" rel="noopener">{{ config('balneabilidade.fonte_nome') }}</a>
        @if($coleta)
            · última coleta em {{ $coleta->format('d/m/Y') }}
        @endif
        @if($praia->dh_balneabilidade_pra)
            · atualizado em {{ $praia->dh_balneabilidade_pra->format('d/m/Y H:i') }}
        @endif
    </p>
    <p class="praia-balneabilidade-nota">A classificação vale para a última coleta publicada, não para uma leitura ao vivo da água neste momento.</p>
</aside>
