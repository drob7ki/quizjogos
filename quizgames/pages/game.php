<?php
$game = $_SESSION['game'];
$questions = $_SESSION['questions'];
$current = $game['current_question'];
$question = $questions[$current];
global $games;
?>

<h5>Pergunta <?php echo ($current + 1) . " / " . $game['total_questions']; ?></h5>
<h4>Quem desenvolveu o jogo: <strong><?php echo htmlspecialchars($question['question']); ?></strong>?</h4>

<form action="index.php?route=game" method="post">
    <?php foreach ($question['answers'] as $idx => $answerId): ?>
        <?php $label = htmlspecialchars($games[$answerId][1]); ?>
        <div>
            <h3>
                <label>
                    <input type="radio" name="answer" value="<?php echo $answerId; ?>" required>
                    <?php echo $label; ?>
                </label>
            </h3>
        </div>
    <?php endforeach; ?>

    <button type="submit" class="btn">Responder</button>
</form>

<p style="margin-top:16px;">
    <a href="index.php?route=start" style="color:#ffb300; font-weight:bold; text-decoration:none;">Desistir e reiniciar</a>
</p>
