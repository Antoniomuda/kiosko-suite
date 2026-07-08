<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

use App\Apps\Tienda\TiendaController;
use App\Core\Auth;
use App\Core\Router;
use App\Core\View;
use Dotenv\Dotenv;

require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/src/Core/helpers.php';

// Cargar variables de entorno (.env real, no versionado)
Dotenv::createImmutable(dirname(__DIR__))->safeLoad();

Auth::iniciar();

$router = new Router();

// ── Rutas públicas ────────────────────────────────────────────────
$router->get('/', function () {
    if (Auth::comprobado()) {
        header('Location: ' . url('dashboard'));
        exit;
    }
    header('Location: ' . url('login'));
    exit;
});

$router->get('/login', function () {
    echo View::render('auth.login');
});

$router->post('/login', function () {
    $usuario  = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';

    if (Auth::intentarLogin($usuario, $password)) {
        header('Location: ' . url('dashboard'));
        exit;
    }

    echo View::render('auth.login', ['error' => 'Usuario o contraseña incorrectos.']);
});

$router->post('/logout', function () {
    Auth::logout();
    header('Location: ' . url('login'));
    exit;
});

// ── Rutas protegidas ──────────────────────────────────────────────
$router->get('/dashboard', function () {
    if (!Auth::comprobado()) {
        header('Location: ' . url('login'));
        exit;
    }

    echo View::render('dashboard.index', [
        'usuario' => Auth::usuarioActual(),
    ]);
});

// ── App: Tienda ───────────────────────────────────────────────────
$router->get('/tienda', function () {
    if (!Auth::comprobado()) {
        header('Location: ' . url('login'));
        exit;
    }

    echo (new TiendaController())->catalogo();
});

$router->despachar($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
