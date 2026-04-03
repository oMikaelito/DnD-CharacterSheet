<?php
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criação de Personagem - Seleção Inicial</title>
    <link rel="stylesheet" href="styles.css">

</head>
<body>
    <div class="container">
        <h1>-= Criação de Personagem =-<br></h1>
        <h2><br>-= Classe e Raça =-<br></h2>
        <form action="atributos.php" method="post">
            <label for="nome">Nome do Personagem:</label>
            <input type="text" id="nome" name="nome" required><br><br>

            <label for="raca">Raça:</label>
            <select id="raca" name="raca">
                <option value="Aarakocra">Aarakocra</option>
                <option value="Anao">Anão</option>
                <option value="Draconato">Draconato</option>
                <option value="Elfo">Elfo</option>
                <option value="Gnomo">Gnomo</option>
                <option value="Genasi">Genasi</option>
                <option value="Golias">Golias</option>
                <option value="Halfling">Halfling</option>
                <option value="Humano">Humano</option>
                <option value="MeioOrc">Meio-Orc</option>
                <option value="Tiefling">Tiefling</option>
            </select><br><br>

            <label for="classe">Classe:</label>
            <select id="classe" name="classe">
                <option value="Artificier">Artificier</option>
                <option value="Arqueiro">Arqueiro</option>
                <option value="Barbaro">Bárbaro</option>
                <option value="Bardo">Bardo</option>
                <option value="Bruxo">Bruxo</option>
                <option value="Clerigo">Clérigo</option>
                <option value="Druida">Druida</option>
                <option value="Feiticeiro">Feiticeiro</option>
                <option value="Ladino">Ladino</option>
                <option value="Lutador">Lutador</option>
                <option value="Mago">Mago</option>
                <option value="Monge">Monge</option>
                <option value="Paladino">Paladino</option>
            </select><br><br>

            <button type="submit">Próximo</button>
        </form>
    </div>
</body>
</html>