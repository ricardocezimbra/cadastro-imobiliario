<?php
require_once __DIR__ . '/Controller.php';

class AuthController extends Controller
{
    public function loginForm(): void
    {
        
        if (!empty($_SESSION['usuario_id'])) {
            $this->redirect('/dashboard');
        }
        $this->view('auth/login');
    }

    public function login(): void
    {
        $email = $this->post('email');
        $senha = $this->post('senha');
        $errors = [];

        if (empty($email)) $errors[] = 'E-mail é obrigatório.';
        if (empty($senha)) $errors[] = 'Senha é obrigatória.';

        if (empty($errors)) {
            $db = Database::getInstance();
            $stmt = $db->prepare('SELECT id, nome, senha FROM usuarios WHERE email = ? LIMIT 1');
            $stmt->execute([$email]);
            $usuario = $stmt->fetch();

            
            if ($usuario && password_verify($senha, $usuario['senha'])) {
                $_SESSION['usuario_id']   = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                session_regenerate_id(true);
                $this->redirect('/dashboard');
            } else {
                $errors[] = 'E-mail ou senha incorretos.';
            }
        }

        $this->view('auth/login', ['errors' => $errors, 'email' => $email]);
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        $this->redirect('/login');
    }
}
