<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        input[type="text"], input[type="radio"] {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container p-5">
        <h1>Form preferenza materia</h1>
        
        <form action="pagina.php" method="GET" target="_blank">
            <label for="nome">Nome </label>
            <input type="text" name="nome" id="nome"><br>
            <label for="cognome">cognome </label>
            <input type="text" name="cognome" id="cognome"><br>
            <label for="materia">Materia preferita </label><br> 
            <input type="radio" name="materia" value="informatica" id="inf"> Informatica
            <input type="radio" name="materia" value="sistemi e reti" id="ser"> Sistemi e reti
            <input type="radio" name="materia" value="tpsit" id="tpsit"> TPSIT
            <input type="submit" value="Invia">
        </form>

    </div>

</body>
</html>