<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Pessoa.php';
require_once __DIR__ . '/../models/Imovel.php';


class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $pessoaModel = new Pessoa();
        $imovelModel = new Imovel();

        $totalPessoas = $pessoaModel->count();
        $totalImoveis = $imovelModel->count();
        $ultimasPessoas = $pessoaModel->findAll(limit: 5);
        $ultimosImoveis = $imovelModel->findAll(limit: 5);

        $this->view('dashboard/index', compact(
            'totalPessoas', 'totalImoveis', 'ultimasPessoas', 'ultimosImoveis'
        ));
    }
}
