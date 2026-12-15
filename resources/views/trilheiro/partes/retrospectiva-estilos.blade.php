<style>
    .retro-palco { display: flex; justify-content: center; margin: 8px 0 20px; }
    .retro-story {
        position: relative;
        width: min(380px, 100%);
        aspect-ratio: 9 / 16;
        border-radius: 28px;
        overflow: hidden;
        background: #14261e;
        box-shadow: 0 18px 40px rgb(20 38 30 / 0.18);
    }
    .retro-progresso { position: absolute; top: 14px; left: 14px; right: 14px; display: flex; gap: 4px; z-index: 2; }
    .retro-progresso span { flex: 1; height: 3px; border-radius: 99px; background: rgb(255 255 255 / 0.28); }
    .retro-progresso span.is-feita { background: #e07826; }
    .retro-slide { display: none; position: absolute; inset: 0; margin: 0; }
    .retro-slide.is-active { display: block; }
    .retro-slide img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .retro-zona { position: absolute; top: 0; bottom: 0; width: 50%; border: 0; background: transparent; z-index: 3; }
    .retro-anterior { left: 0; }
    .retro-proximo { right: 0; }
    .retro-acoes { display: flex; flex-wrap: wrap; gap: 8px; justify-content: center; margin: 0 0 16px; }
    .retro-link {
        display: flex;
        gap: 8px;
        align-items: center;
        max-width: 640px;
        margin: 0 auto 16px;
        padding: 10px 12px;
        border: 1px solid #d9e2dc;
        border-radius: 10px;
        background: #fff;
    }
    .retro-link input { flex: 1; border: 0; background: transparent; font-size: 0.9rem; }
    .retro-ajuda { text-align: center; }
</style>
<script>
    (function () {
        var slides = Array.prototype.slice.call(document.querySelectorAll('#retro-story .retro-slide'));
        var marcas = Array.prototype.slice.call(document.querySelectorAll('#retro-progresso span'));
        var atual = 0;

        function carregar(indice) {
            if (!slides[indice]) return;
            var img = slides[indice].querySelector('img');
            if (img && !img.getAttribute('src')) {
                img.src = img.getAttribute('data-src');
            }
        }

        function mostrar(indice) {
            if (!slides.length) return;
            atual = (indice + slides.length) % slides.length;
            slides.forEach(function (slide, i) {
                slide.classList.toggle('is-active', i === atual);
            });
            marcas.forEach(function (marca, i) {
                marca.classList.toggle('is-feita', i <= atual);
            });
            carregar(atual);
            carregar(atual + 1);
        }

        var anterior = document.getElementById('retro-anterior');
        var proximo = document.getElementById('retro-proximo');
        if (anterior) anterior.addEventListener('click', function () { mostrar(atual - 1); });
        if (proximo) proximo.addEventListener('click', function () { mostrar(atual + 1); });
        document.addEventListener('keydown', function (evento) {
            if (evento.key === 'ArrowRight') mostrar(atual + 1);
            if (evento.key === 'ArrowLeft') mostrar(atual - 1);
        });
        mostrar(0);

        var copiar = document.getElementById('retro-copiar');
        if (copiar) {
            copiar.addEventListener('click', function () {
                var campo = document.getElementById('retro-url');
                if (!campo) return;
                campo.select();
                campo.setSelectionRange(0, 99999);
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(campo.value);
                } else {
                    document.execCommand('copy');
                }
                copiar.textContent = 'Copiado';
                setTimeout(function () { copiar.textContent = 'Copiar'; }, 1600);
            });
        }

        var nativo = document.getElementById('retro-share');
        if (nativo && navigator.share) {
            nativo.hidden = false;
            nativo.addEventListener('click', function () {
                navigator.share({
                    title: nativo.getAttribute('data-title'),
                    text: nativo.getAttribute('data-text'),
                    url: nativo.getAttribute('data-url')
                });
            });
        }
    })();
</script>
