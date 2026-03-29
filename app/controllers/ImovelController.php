<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Imovel.php';
require_once __DIR__ . '/../models/Pessoa.php';


class ImovelController extends Controller
{
    private Imovel $model;
    private Pessoa $pessoaModel;

    public function __construct()
    {
        $this->model       = new Imovel();
        $this->pessoaModel = new Pessoa();
    }

    
    public function index(): void
    {
        $this->requireAuth();

        $busca  = $this->get('busca');
        $pagina = max(1, $this->getInt('pagina', 1));
        $offset = ($pagina - 1) * ITEMS_PER_PAGE;

        $imoveis     = $this->model->findAll(busca: $busca, limit: ITEMS_PER_PAGE, offset: $offset);
        $total       = $this->model->count($busca);
        $totalPaginas = (int)ceil($total / ITEMS_PER_PAGE);

        $this->view('imoveis/index', compact('imoveis', 'busca', 'pagina', 'totalPaginas', 'total'));
    }

    
    public function create(): void
    {
        $this->requireAuth();

        $pessoas = $this->pessoaModel->findAll();

        if (empty($pessoas)) {
            $this->flash('error', 'Cadastre ao menos uma pessoa antes de adicionar um imóvel.');
            $this->redirect('/pessoas/create');
        }

        $this->view('imoveis/form', ['imovel' => [], 'pessoas' => $pessoas, 'errors' => []]);
    }

    
    public function store(): void
    {
        $this->requireAuth();

        $dados  = $this->getDadosForm();
        $errors = $this->validar($dados);

        if (!empty($errors)) {
            $pessoas = $this->pessoaModel->findAll();
            $this->view('imoveis/form', ['imovel' => $dados, 'pessoas' => $pessoas, 'errors' => $errors]);
            return;
        }

        $this->model->create($dados);
        $this->flash('success', 'Imóvel cadastrado com sucesso!');
        $this->redirect('/imoveis');
    }

    
    public function edit(): void
    {
        $this->requireAuth();

        $id     = $this->getInt('id');
        $imovel = $this->model->findById($id);

        if (!$imovel) {
            $this->flash('error', 'Imóvel não encontrado.');
            $this->redirect('/imoveis');
        }

        $pessoas = $this->pessoaModel->findAll();
        $this->view('imoveis/form', ['imovel' => $imovel, 'pessoas' => $pessoas, 'errors' => [], 'editando' => true]);
    }

    
    public function update(): void
    {
        $this->requireAuth();

        $id     = (int)($_POST['id'] ?? 0);
        $dados  = $this->getDadosForm();
        $errors = $this->validar($dados);

        if (!empty($errors)) {
            $pessoas = $this->pessoaModel->findAll();
            $dados['id'] = $id;
            $this->view('imoveis/form', ['imovel' => $dados, 'pessoas' => $pessoas, 'errors' => $errors, 'editando' => true]);
            return;
        }

        $this->model->update($id, $dados);
        $this->flash('success', 'Imóvel atualizado com sucesso!');
        $this->redirect('/imoveis');
    }

    
    public function delete(): void
    {
        $this->requireAuth();

        $id = (int)($_POST['id'] ?? 0);
        $this->model->delete($id);
        $this->flash('success', 'Imóvel excluído com sucesso!');
        $this->redirect('/imoveis');
    }

    private function getDadosForm(): array
    {
        return [
            'logradouro'  => $this->post('logradouro'),
            'numero'      => $this->post('numero'),
            'bairro'      => $this->post('bairro'),
            'complemento' => $this->post('complemento'),
            'pessoa_id'   => (int)($_POST['pessoa_id'] ?? 0),
        ];
    }

    private function validar(array $dados): array
    {
        $errors = [];

        if (empty($dados['logradouro'])) $errors[] = 'Logradouro é obrigatório.';
        if (empty($dados['numero']))     $errors[] = 'Número é obrigatório.';
        if (empty($dados['bairro']))     $errors[] = 'Bairro é obrigatório.';

        if (empty($dados['pessoa_id'])) {
            $errors[] = 'Proprietário é obrigatório.';
        } elseif (!$this->pessoaModel->findById($dados['pessoa_id'])) {
            $errors[] = 'Proprietário inválido.';
        }

        return $errors;
    }
}
