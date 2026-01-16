<?php
// 1. Démarrage GLOBAL de la session (Très important !)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Point d'entrée unique de l'application

// Charger l'autoloader de Composer
require_once __DIR__ . '/../vendor/autoload.php';

// Charger les variables d'environnement depuis .env si le fichier existe
if (file_exists(__DIR__ . '/../.env')) {
    $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue; // Ignorer les commentaires
        }
        list($key, $value) = explode('=', $line, 2);
        $_ENV[trim($key)] = trim($value);
    }
}

// Initialiser la connexion à la base de données
\App\Database\Database::init();

// Charger les routes
$routes = require __DIR__ . '/../config/routes.php';

// Récupérer l'URI demandée (sans les paramètres GET)
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Si l'URI est vide, utiliser '/'
if (empty($uri) || $uri === '/') {
    $uri = '/';
}

// Chercher la route correspondante
$routeFound = false;
foreach ($routes as $route => $handler) {
    // Correspondance exacte ou correspondance avec préfixe pour les routes avec paramètres
    if ($route === $uri || ($route !== '/' && strpos($uri, $route) === 0)) {
        $routeFound = true;
        list($controllerName, $method) = $handler;
        
        // Construire le nom complet de la classe
        $controllerClass = 'App\\Controllers\\' . $controllerName;
        
        // Vérifier que la classe existe
        if (!class_exists($controllerClass)) {
            http_response_code(404);
            die("Controller not found: {$controllerClass}");
        }
        
        // Instancier le contrôleur et appeler la méthode
        $controller = new $controllerClass();
        
        if (!method_exists($controller, $method)) {
            http_response_code(404);
            die("Method not found: {$method}");
        }
        
        // Appeler la méthode du contrôleur
        $controller->$method();
        break;
    }
}

// Si aucune route n'a été trouvée
if (!$routeFound) {
    http_response_code(404);
    echo "Page not found: {$uri}";
}

