<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suma de dos numeros</title>
</head>
<body>
    <form method="POST">
        @csrf
        <label for="num1"> Numero 1 </label>
        <input type="number" name="num1" id="num1" required>
        <br>
        <label for="num2"> Numero 2 </label>
        <input type="number" name="num2" id="num2" required>
        <br>
        <button type="submit">Enviar </button>
        @if(isset($resultado))
            <h3> Resultado de la suma es: {{$resultado}}</h3>
        @endif
    
</form>    
</body>
</html>