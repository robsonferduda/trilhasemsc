@if($praia->urlImagem())
    <p class="praia-imagem">
        <img src="{{ $praia->urlImagem() }}" alt="{{ $praia->nm_praia_pra }} vista de cima">
    </p>
@endif
