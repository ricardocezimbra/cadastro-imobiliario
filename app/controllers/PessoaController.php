<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Pessoa.php';


class PessoaController extends Controller
{
    private Pessoa $model;

    public function __construct()
    {
        $this->model = new Pessoa();
    }

    public function index(): void
    {
        $this->requireAuth();

        $busca  = $this->get('busca');
        $pagina = max(1, $this->getInt('pagina', 1));
        $offset = ($pagina - 1) * ITEMS_PER_PAGE;

        $pessoas = $this->model->findAll(
            busca: $busca,
            limit: ITEMS_PER_PAGE,
            offset: $offset
        );
        $total       = $this->model->count($busca);
        $totalPaginas = (int)ceil($total / ITEMS_PER_PAGE);

        $this->view('pessoas/index', compact('pessoas', 'busca', 'pagina', 'totalPaginas', 'total'));
    }

    public function create(): void
    {
        $this->requireAuth();
        $this->view('pessoas/form', ['pessoa' => [], 'errors' => []]);
    }

    public function store(): void
    {
        $this->requireAuth();

        $dados  = $this->getDadosForm();
        $errors = $this->validar($dados);

        if (!empty($errors)) {
            $this->view('pessoas/form', ['pessoa' => $dados, 'errors' => $errors]);
            return;
        }

        // Verifica CPF duplicado
        if ($this->model->findByCpf($dados['cpf'])) {
            $errors[] = 'Este CPF já está cadastrado.';
            $this->view('pessoas/form', ['pessoa' => $dados, 'errors' => $errors]);
            return;
        }

        $this->model->create($dados);
        $this->flash('success', 'Pessoa cadastrada com sucesso!');
        $this->redirect('/pessoas');
    }

    public function edit(): void
    {
        $this->requireAuth();

        $id     = $this->getInt('id');
        $pessoa = $this->model->findById($id);

        if (!$pessoa) {
            $this->flash('error', 'Pessoa não encontrada.');
            $this->redirect('/pessoas');
        }

        $this->view('pessoas/form', ['pessoa' => $pessoa, 'errors' => [], 'editando' => true]);
    }

    public function update(): void
    {
        $this->requireAuth();

        $id     = (int)($_POST['id'] ?? 0);
        $dados  = $this->getDadosForm();
        $errors = $this->validar($dados);

        if (!empty($errors)) {
            $dados['id'] = $id;
            $this->view('pessoas/form', ['pessoa' => $dados, 'errors' => $errors, 'editando' => true]);
            return;
        }

        $outra = $this->model->findByCpf($dados['cpf']);
        if ($outra && $outra['id'] != $id) {
            $errors[] = 'Este CPF já está cadastrado para outra pessoa.';
            $dados['id'] = $id;
            $this->view('pessoas/form', ['pessoa' => $dados, 'errors' => $errors, 'editando' => true]);
            return;
        }

        $this->model->update($id, $dados);
        $this->flash('success', 'Pessoa atualizada com sucesso!');
        $this->redirect('/pessoas');
    }

    public function delete(): void
    {
        $this->requireAuth();

        $id = (int)($_POST['id'] ?? 0);

        try {
            $this->model->delete($id);
            $this->flash('success', 'Pessoa excluída com sucesso!');
        } catch (PDOException $e) {
            
            $this->flash('error', 'Não é possível excluir esta pessoa pois ela possui imóveis cadastrados.');
        }

        $this->redirect('/pessoas');
    }


    private function getDadosForm(): array
    {
        return [
            'nome'             => $this->post('nome'),
            'data_nascimento'  => $this->post('data_nascimento'),
            'cpf'              => $this->limparCpf($this->post('cpf')),
            'sexo'             => $this->post('sexo'),
            'telefone'         => $this->post('telefone'),
            'email'            => $this->post('email'),
        ];
    }

    private function validar(array $dados): array
    {
        $errors = [];

        if (empty($dados['nome'])) {
            $errors[] = 'Nome é obrigatório.';
        } elseif (strlen($dados['nome']) < 3) {
            $errors[] = 'Nome deve ter ao menos 3 caracteres.';
        }

        if (empty($dados['data_nascimento'])) {
            $errors[] = 'Data de nascimento é obrigatória.';
        } elseif (!$this->validarData($dados['data_nascimento'])) {
            $errors[] = 'Data de nascimento inválida.';
        }

        if (empty($dados['cpf'])) {
            $errors[] = 'CPF é obrigatório.';
        } elseif (!$this->validarCpf($dados['cpf'])) {
            $errors[] = 'CPF inválido.';
        }

        if (empty($dados['sexo']) || !in_array($dados['sexo'], ['M', 'F', 'O'])) {
            $errors[] = 'Sexo é obrigatório.';
        }

        if (!empty($dados['email']) && !filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'E-mail inválido.';
        }

        return $errors;
    }

    private function limparCpf(string $cpf): string
    {
        return preg_replace('/\D/', '', $cpf);
    }

    private function validarCpf(string $cpf): bool
    {
        $cpf = $this->limparCpf($cpf);

        if (strlen($cpf) !== 11 || preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }

        for ($t = 9; $t < 11; $t++) {
            $sum = 0;
            for ($c = 0; $c < $t; $c++) {
                $sum += (int)$cpf[$c] * (($t + 1) - $c);
            }
            $remainder = (($sum * 10) % 11) % 10;
            if ((int)$cpf[$c] !== $remainder) {
                return false;
            }
        }
        return true;
    }

    private function validarData(string $data): bool
    {
        $d = \DateTime::createFromFormat('Y-m-d', $data);
        return $d && $d->format('Y-m-d') === $data && $d < new \DateTime();
    }
}
