<?php

abstract class Controller
{
    
    protected function view(string $view, array $data = []): void
    {
        
        extract($data);

        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            die("View não encontrada: {$view}");
        }

        require_once $viewFile;
    }

    
    protected function redirect(string $path): void
    {
        header('Location: ' . APP_URL . $path);
        exit;
    }

    
    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    
    protected function requireAuth(): void
    {
        if (empty($_SESSION['usuario_id'])) {
            $this->redirect('/login');
        }
    }

    
    protected function e(mixed $value): string
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }

    
    protected function sanitize(string $input): string
    {
        return trim(strip_tags($input));
    }

    
    protected function post(string $key, string $default = ''): string
    {
        return $this->sanitize($_POST[$key] ?? $default);
    }

    
    protected function get(string $key, string $default = ''): string
    {
        return $this->sanitize($_GET[$key] ?? $default);
    }

    
    protected function getInt(string $key, int $default = 0): int
    {
        return (int)($this->get($key) ?: $default);
    }
}
