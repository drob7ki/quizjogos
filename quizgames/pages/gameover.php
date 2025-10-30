<?php
$game = $_SESSION['game'];
$total_questions = $game['total_questions'];
$correct = $game['correct_answers'];
$incorrect = $game['incorrect_answers'];
?>
<h1>Fim do Quiz 🎮</h1>
<hr>

<h3>Total de perguntas: <strong class="result-value"><?php echo $total_questions; ?></strong></h3>
<h3>Respostas corretas: <strong class="result-value"><?php echo $correct; ?></strong></h3>
<h3>Respostas erradas: <strong class="result-value"><?php echo $incorrect; ?></strong></h3>

<div style="margin-top:18px;">
    <a href="index.php?route=start" class="btn btn-secondary">Jogar novamente</a>
</div>

<?php
unset($_SESSION['game'], $_SESSION['questions']);
?>
