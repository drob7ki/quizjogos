<?php
// index.php - Front controller simples
session_start();

$games = require __DIR__ . '/data/games.php';


// Rota (default 'start')
$route = $_GET['route'] ?? 'start';

// Se formulário POST do start foi enviado, prepara o jogo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $route === 'start') {
    $total_questions = intval($_POST['text_total_questions'] ?? 10);
    if ($total_questions < 1) $total_questions = 1;
    if ($total_questions > 20) $total_questions = 20;

    prepare_game($total_questions, $games);
    header('Location: index.php?route=game');
    exit;
}

// Se envio de resposta durante o jogo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $route === 'game') {
    // Espera 'answer' com o índice selecionado
    $selected = isset($_POST['answer']) ? intval($_POST['answer']) : null;

    if (isset($_SESSION['game'], $_SESSION['questions'])) {
        $game = &$_SESSION['game'];
        $questions = &$_SESSION['questions'];
        $current = $game['current_question'];

        // verifica bounds
        if (isset($questions[$current])) {
            $q = $questions[$current];
            if ($selected === (int)$q['correct_answer']) {
                $game['correct_answers']++;
            } else {
                $game['incorrect_answers']++;
            }
            $game['current_question']++;

            // se terminou
            if ($game['current_question'] >= $game['total_questions']) {
                header('Location: index.php?route=gameover');
                exit;
            } else {
                header('Location: index.php?route=game');
                exit;
            }
        }
    }
}

// Função para preparar o jogo: seleciona perguntas, alternativas e armazena em session
function prepare_game(int $total_questions, array $games)
{
    // garante que exista
    if ($total_questions < 1) $total_questions = 1;
    if ($total_questions > count($games)) $total_questions = count($games);

    $ids = [];
    $countCapitals = count($games);

    // Seleciona índices únicos aleatórios
    while (count($ids) < $total_questions) {
        $id = rand(0, $countCapitals - 1);
        if (!in_array($id, $ids, true)) $ids[] = $id;
    }

    $questions = [];
    foreach ($ids as $id) {
        $answers = [$id];
        // gera 2 alternativas incorretas
        while (count($answers) < 3) {
            $tmp = rand(0, $countCapitals - 1);
            if (!in_array($tmp, $answers, true)) $answers[] = $tmp;
        }
        shuffle($answers); // embaralha posições

        $questions[] = [
            'question' => $games[$id][0],   // nome do país
            'correct_answer' => $id,           // id (index) da capital correta
            'answers' => $answers              // array de 3 índices (um correto)
        ];
    }

    $_SESSION['questions'] = $questions;
    $_SESSION['game'] = [
        'total_questions' => $total_questions,
        'current_question' => 0,
        'correct_answers' => 0,
        'incorrect_answers' => 0
    ];
}

// Carrega header
require_once __DIR__ . '/scripts/header.php';

// Decide qual página incluir
switch ($route) {
    case 'start':
        require_once __DIR__ . '/pages/start.php';
        break;
    case 'game':
        // se não houver jogo preparado, redireciona para start
        if (!isset($_SESSION['questions']) || !isset($_SESSION['game'])) {
            header('Location: index.php?route=start');
            exit;
        }
        require_once __DIR__ . '/pages/game.php';
        break;
    case 'gameover':
        if (!isset($_SESSION['game'])) {
            header('Location: index.php?route=start');
            exit;
        }
        require_once __DIR__ . '/pages/gameover.php';
        break;
    default:
        require_once __DIR__ . '/pages/404.php';
        break;
}

// Carrega footer
require_once __DIR__ . '/scripts/footer.php';
