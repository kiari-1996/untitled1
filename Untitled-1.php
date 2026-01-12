<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Web Personal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Mi Página Web Personal</h1>

    <section>
        <h2>Información Personal</h2>
        <p><strong>Nombre:</strong> Juan Pérez</p>
        <p><strong>Carrera:</strong> Ingeniería en Sistemas</p>
        <p><strong>Correo:</strong> juanperez@email.com</p>
    </section>

    <section>
        <h2>Calculadora en PHP</h2>

        <form method="post">
            <input type="number" name="num1" placeholder="Número 1" required>
            <select name="operacion">
                <option value="suma">+</option>
                <option value="resta">-</option>
                <option value="multiplicacion">*</option>
                <option value="division">/</option>
            </select>
            <input type="number" name="num2" placeholder="Número 2" required>
            <button type="submit">Calcular</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $num1 = $_POST["num1"];
            $num2 = $_POST["num2"];
            $operacion = $_POST["operacion"];
            $resultado = 0;

            switch ($operacion) {
                case "suma":
                    $resultado = $num1 + $num2;
                    break;
                case "resta":
                    $resultado = $num1 - $num2;
                    break;
                case "multiplicacion":
                    $resultado = $num1 * $num2;
                    break;
                case "division":
                    if ($num2 != 0) {
                        $resultado = $num1 / $num2;
                    } else {
                        echo "<p>Error: No se puede dividir entre cero.</p>";
                        exit;
                    }
                    break;
            }

            echo "<h3>Resultado: $resultado</h3>";
        }
        ?>
    </section>

</body>
</html>