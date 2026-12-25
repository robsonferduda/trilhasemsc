<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Praia;
use App\Regiao;
use Flash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PraiaAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $praias = Praia::with('regiao')
            ->orderByRaw('nu_ordem_pra is null')
            ->orderBy('nu_ordem_pra')
            ->orderBy('nm_praia_pra')
            ->get();

        return view('admin.praias.index', compact('praias'));
    }

    public function novo()
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $praia = new Praia([
            'fl_mapeada_pra' => 0,
        ]);

        return view('admin.praias.form', [
            'praia' => $praia,
            'regioes' => $this->regioes(),
        ]);
    }

    public function criar(Request $request)
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $praia = new Praia();
        $this->preencher($praia, $request);
        $praia->save();
        $this->salvarImagem($praia, $request);

        Flash::success('Praia cadastrada.');

        return redirect()->route('admin.praias.editar', $praia->cd_praia_pra);
    }

    public function editar($id)
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $praia = Praia::findOrFail($id);

        return view('admin.praias.form', [
            'praia' => $praia,
            'regioes' => $this->regioes(),
        ]);
    }

    public function atualizar(Request $request, $id)
    {
        if ($redir = $this->recusarSeNaoAdmin()) {
            return $redir;
        }

        $praia = Praia::findOrFail($id);
        $this->preencher($praia, $request);
        $praia->save();
        $this->salvarImagem($praia, $request);

        Flash::success('Praia atualizada.');

        return redirect()->route('admin.praias.editar', $praia->cd_praia_pra);
    }

    protected function recusarSeNaoAdmin()
    {
        if (Auth::guest() || trim(Auth::user()->id_role) !== 'ADMIN') {
            return redirect('login');
        }

        return null;
    }

    protected function regioes()
    {
        return Regiao::orderBy('nm_regiao_reg')->get();
    }

    protected function preencher(Praia $praia, Request $request)
    {
        $id = $praia->exists ? $praia->cd_praia_pra : null;

        $dados = $request->validate([
            'nm_praia_pra' => 'required|string|max:255',
            'ds_url_pra' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('praia_pra', 'ds_url_pra')->ignore($id, 'cd_praia_pra'),
            ],
            'cd_regiao_reg' => 'required|integer|exists:regiao_reg,cd_regiao_reg',
            'nu_ordem_pra' => 'nullable|integer|min:1|max:99',
            'fl_mapeada_pra' => 'required|in:0,1',
            'ds_youtube_pra' => 'nullable|string|max:255',
            'nm_ima_municipio_pra' => 'nullable|string|max:120',
            'ds_ima_balneario_pra' => 'nullable|string',
            'txt_descricao_pra' => 'nullable|string',
            'imagem' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:8192',
        ], [
            'nm_praia_pra.required' => 'Informe o nome da praia.',
            'ds_url_pra.regex' => 'A URL deve ter só letras minúsculas, números e hífen.',
            'ds_url_pra.unique' => 'Já existe uma praia com esta URL.',
            'cd_regiao_reg.required' => 'Escolha a região.',
            'imagem.image' => 'O arquivo precisa ser uma imagem.',
            'imagem.mimes' => 'Use JPG, PNG ou WEBP.',
            'imagem.max' => 'A imagem deve ter no máximo 8 MB.',
        ]);

        $url = trim((string) ($dados['ds_url_pra'] ?? ''));
        if ($url === '') {
            $url = Str::slug($dados['nm_praia_pra']);
        }

        $youtube = trim((string) ($dados['ds_youtube_pra'] ?? ''));
        if ($youtube !== '' && !Praia::extrairYoutubeId($youtube)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'ds_youtube_pra' => 'Informe um link válido do YouTube.',
            ]);
        }

        $praia->nm_praia_pra = $dados['nm_praia_pra'];
        $praia->ds_url_pra = $url;
        $praia->cd_regiao_reg = $dados['cd_regiao_reg'];
        $praia->nu_ordem_pra = $dados['nu_ordem_pra'] ?: null;
        $praia->fl_mapeada_pra = (int) $dados['fl_mapeada_pra'];
        $praia->ds_youtube_pra = $youtube !== '' ? $youtube : null;
        $praia->nm_ima_municipio_pra = trim((string) ($dados['nm_ima_municipio_pra'] ?? '')) ?: null;
        $praia->ds_ima_balneario_pra = trim((string) ($dados['ds_ima_balneario_pra'] ?? '')) ?: null;
        $praia->txt_descricao_pra = trim((string) ($dados['txt_descricao_pra'] ?? '')) ?: null;
    }

    protected function salvarImagem(Praia $praia, Request $request)
    {
        if ($request->input('remover_imagem') === '1' && $praia->nm_imagem_pra) {
            $this->apagarImagem($praia->nm_imagem_pra);
            $praia->nm_imagem_pra = null;
            $praia->save();
        }

        if (!$request->hasFile('imagem')) {
            return;
        }

        $dir = public_path('img/praias');
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $extensao = strtolower($request->file('imagem')->getClientOriginalExtension() ?: 'jpg');
        $arquivo = $praia->ds_url_pra . '-' . time() . '.' . $extensao;
        $request->file('imagem')->move($dir, $arquivo);

        if ($praia->nm_imagem_pra) {
            $this->apagarImagem($praia->nm_imagem_pra);
        }

        $praia->nm_imagem_pra = $arquivo;
        $praia->save();
    }

    protected function apagarImagem($arquivo)
    {
        $caminho = public_path('img/praias/' . basename($arquivo));
        if (is_file($caminho)) {
            unlink($caminho);
        }
    }
}
