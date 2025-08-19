<?php

use Slim\App;
use Slim\Views\Twig;
use Slim\Views\TwigMiddleware;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

return function (App $app) {
    // Middleware do Twig
    $twig = Twig::create(__DIR__ . '/../templates', ['cache' => false]);
    $app->add(TwigMiddleware::create($app, $twig));

    /**
     * Rota raiz "/" → redireciona para login
     */
    $app->get('/', function (Request $request, Response $response) {
        return $response
            ->withHeader('Location', '/login')
            ->withStatus(302);
    });

    /**
     * Página de Login
     */
    $app->get('/login', function (Request $request, Response $response) use ($twig) {
        return $twig->render($response, 'login.twig');
    });

    /**
     * Autenticação de Login (POST)
     */
    $app->post('/login', function (Request $request, Response $response) {
        $data = (array)$request->getParsedBody();
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        // Exemplo fixo (você vai integrar com DB depois)
        if ($email === "admin@teste.com" && $password === "123456") {
            $_SESSION['user'] = $email;
            return $response
                ->withHeader('Location', '/dashboard')
                ->withStatus(302);
        }

        // Volta para login se falhar
        return $response
            ->withHeader('Location', '/login')
            ->withStatus(302);
    });

    /**
     * Registro de usuário
     */
    $app->get('/register', function (Request $request, Response $response) use ($twig) {
        return $twig->render($response, 'register.twig');
    });

    $app->post('/register', function (Request $request, Response $response) {
        $data = (array)$request->getParsedBody();
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        // Aqui você salvaria no banco (exemplo simples)
        $_SESSION['user'] = $email;

        return $response
            ->withHeader('Location', '/dashboard')
            ->withStatus(302);
    });

    /**
     * Dashboard (rota protegida)
     */
    $app->get('/dashboard', function (Request $request, Response $response) use ($twig) {
        if (!isset($_SESSION['user'])) {
            return $response
                ->withHeader('Location', '/login')
                ->withStatus(302);
        }

        return $twig->render($response, 'dashboard.twig', [
            'user' => $_SESSION['user']
        ]);
    });

    /**
     * Logout
     */
    $app->get('/logout', function (Request $request, Response $response) {
        session_destroy();
        return $response
            ->withHeader('Location', '/login')
            ->withStatus(302);
    });
};
