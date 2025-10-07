<?php
$dado = rand(1,20);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D20</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap">
</head>

<body>
     <h1>Roll it.</h1>

    <div class="dado"><?= $dado ?></div>

    <a href="d20.php" class="botao">Rolar novamente</a>
</body>
</html>
