<div class="mb-3">
    <a href="{{ route('admin.radar.noticias') }}" class="btn btn-sm {{ request()->is('admin/radar/noticias*') ? 'btn-success' : 'btn-outline-success' }}">Notícias</a>
    <a href="{{ route('admin.radar.fontes') }}" class="btn btn-sm {{ request()->is('admin/radar/fontes*') ? 'btn-success' : 'btn-outline-success' }}">Fontes</a>
    <a href="{{ route('admin.radar.temas') }}" class="btn btn-sm {{ request()->is('admin/radar/temas*') ? 'btn-success' : 'btn-outline-success' }}">Temas</a>
    <a href="{{ route('admin.radar.entidades') }}" class="btn btn-sm {{ request()->is('admin/radar/entidades*') ? 'btn-success' : 'btn-outline-success' }}">Lugares</a>
    <a href="{{ route('radar') }}" class="btn btn-sm btn-outline-primary" target="_blank">Ver tela pública</a>
</div>
