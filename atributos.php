<?php
// Verifica se o formulário foi enviado e atribui os valores ou define como vazio.
$nome = $_POST['nome'] ?? '';
$raca = $_POST['raca'] ?? '';
$classe = $_POST['classe'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criação de Personagem - Atributos</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>-=Seleção de atributos (27 Pontos)=-<br></h1>
        <h4>Nome: <?php echo htmlspecialchars($nome); ?></h4>
        <h4>Raça: <?php echo htmlspecialchars($raca); ?></h4>
        <h4>Classe: <?php echo htmlspecialchars($classe); ?></h4>

        <form action="resultado.php" method="post">
            <input type="hidden" name="nome" value="<?php echo htmlspecialchars($nome); ?>">
            <input type="hidden" name="raca" value="<?php echo htmlspecialchars($raca); ?>">
            <input type="hidden" name="classe" value="<?php echo htmlspecialchars($classe); ?>">

            <label for="forca">Força:</label>
            <input type="number" id="forca" name="forca" min="8" max="15" required><br>

            <label for="destreza">Destreza:</label>
            <input type="number" id="destreza" name="destreza" min="8" max="15" required><br>

            <label for="constituicao">Constituição:</label>
            <input type="number" id="constituicao" name="constituicao" min="8" max="15" required><br>

            <label for="inteligencia">Inteligência:</label>
            <input type="number" id="inteligencia" name="inteligencia" min="8" max="15" required><br>

            <label for="sabedoria">Sabedoria:</label>
            <input type="number" id="sabedoria" name="sabedoria" min="8" max="15" required><br>

            <label for="carisma">Carisma:</label>
            <input type="number" id="carisma" name="carisma" min="8" max="15" required><br>

            <button type="submit">Finalizar</button>
        </form>
    </div>
</body>
</html>
