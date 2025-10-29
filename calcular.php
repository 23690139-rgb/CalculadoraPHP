<!DOCTYPE html>
<html>
<head>
<title>Resultado</title>
<style>
  body {
    font-family: Arial, sans-serif;
    background-color: #f3f3f3;
  }

  .contenedor {
    width: 350px;
    background: white;
    padding: 20px;
    margin: 80px auto;
    border-radius: 10px;
    box-shadow: 0px 0px 10px #aaa;
    text-align: center;
  }

  .boton {
    display: inline-block;
    padding: 10px 15px;
    margin-top: 15px;
    background: #fdf4a0ff;
    color: white;
    border-radius: 5px;
    text-decoration: none;
  }

  .boton:hover {
    background: #f7c1fcff;
  }

  .titulo {
    font-size: 22px;
    margin-bottom: 15px;
  }
</style>
</head>
<body>

<div class="contenedor">
  <div class="titulo">Resultado</div>

  <?php
  if ($_REQUEST['radio1'] == "suma") {
      $suma = $_REQUEST['valor1'] + $_REQUEST['valor2'];
      echo "La suma es: " . $suma;

  } elseif ($_REQUEST['radio1'] == "resta") {
      $resta = $_REQUEST['valor1'] - $_REQUEST['valor2'];
      echo "La resta es: " . $resta;

  } elseif ($_REQUEST['radio1'] == "multiplicacion") {
      $multi = $_REQUEST['valor1'] * $_REQUEST['valor2'];
      echo "La multiplicacion es: " . $multi;

  } elseif ($_REQUEST['radio1'] == "division") {
      if ($_REQUEST['valor2'] != 0) {
          $div = $_REQUEST['valor1'] / $_REQUEST['valor2'];
          echo "La division es: " . $div;
      } else {
          echo "Error: No se puede dividir entre 0";
      }
  }
  ?>

  <br><br>
  <a class="boton" href="index.html">Volver al inicio</a>
</div>

</body>
</html>


