<header class="position-relative">
   <div class="container">
      <div class="row bg-white shadow mt-n5 border-radius-lg pb-4 p-4 mx-sm-0 mx-1 position-relative">
         <form action="{{ route('radar') }}" method="GET">
              @if(!empty($filtros['entidade']))
                 <input type="hidden" name="entidade" value="{{ $filtros['entidade'] }}">
              @endif
              <div class="row">
                 <div class="col-lg-4 col-md-12 mt-2">
                    <label>Buscar</label>
                    <input type="text" name="q" class="form-control" value="{{ $filtros['q'] }}" placeholder="Trilha, parque, interdição...">
                 </div>
                 <div class="col-lg-2 col-md-6 mt-2">
                    <label>Situação</label>
                    <select class="form-control" name="tipo">
                       <option value="">Todas</option>
                       @foreach(config('radar.tipos_evento') as $codigo => $meta)
                          <option value="{{ $codigo }}" {{ $filtros['tipo'] === $codigo ? 'selected' : '' }}>{{ $meta['nome'] }}</option>
                       @endforeach
                    </select>
                 </div>
                 <div class="col-lg-2 col-md-6 mt-2">
                    <label>Tema</label>
                    <select class="form-control" name="tema">
                       <option value="">Todos</option>
                       @foreach($temas as $tema)
                          <option value="{{ $tema->sg_tema_rat }}" {{ $filtros['tema'] === $tema->sg_tema_rat ? 'selected' : '' }}>{{ $tema->nm_tema_rat }}</option>
                       @endforeach
                    </select>
                 </div>
                 <div class="col-lg-2 col-md-6 mt-2">
                    <label>Município</label>
                    <select class="form-control" name="cidade">
                       <option value="">Santa Catarina</option>
                       @foreach($cidades as $cidade)
                          <option value="{{ $cidade->cd_cidade_cde }}" {{ (string) $filtros['cidade'] === (string) $cidade->cd_cidade_cde ? 'selected' : '' }}>{{ $cidade->nm_cidade_cde }}</option>
                       @endforeach
                    </select>
                 </div>
                 <div class="col-lg-2 col-md-6 mt-2">
                    <label class="d-none d-lg-block">&nbsp;</label>
                    <button type="submit" class="btn bg-gradient-success w-100 mb-0">Filtrar</button>
                 </div>
              </div>
         </form>
      </div>
   </div>
</header>
