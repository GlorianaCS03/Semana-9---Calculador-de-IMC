<!DOCTYPE html>

<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>
        <?php

//  Seccion PHP (BACKEND)
// Aquí se procesan los datos del formulario y se calcula el IMC

$resultado = "";
$clasificacion = "";
$nombre = "";
$peso = "";
$estatura = "";

// Verifica si el formulario 
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $nombre = $_POST["nombre"];
    $peso = $_POST["peso"];
    $estatura = $_POST["estatura"];

    // Validación 
    if($peso > 0 && $estatura > 0){
        // Cálculo del IMC
        $imc = $peso / ($estatura * $estatura);
        $resultado = number_format($imc, 2);

        // Clasificación del IMC
        if($imc < 18.5){
            $clasificacion = "Bajo peso";
        } elseif($imc < 25){
            $clasificacion = "Normal";
        } elseif($imc < 30){
            $clasificacion = "Sobrepeso";
        } else {
            $clasificacion = "Obesidad";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">


<!--  Seccion HTML (FRONTEND) -->

<head>
<meta charset="UTF-8">
<title>Calculadora IMC</title>

<!-- Bootstrap (DISEÑO) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">

        <!-- Titulo -->
        <h2 class="text-center mb-4">Calculadora de IMC</h2>

        <!-- Formulario -->
        <form method="POST">
            <input type="text" name="nombre" class="form-control mb-2" placeholder="Nombre" required>
            <input type="number" step="0.1" name="peso" class="form-control mb-2" placeholder="Peso (kg)" required>
            <input type="number" step="0.01" name="estatura" class="form-control mb-2" placeholder="Estatura (m)" required>

            <button class="btn btn-primary w-100">Calcular</button>
        </form>

        <!-- Resultados (PHP dentro de HTML) -->
        <?php if($resultado != ""): ?>
            <div class="alert alert-success mt-4 text-center">

                <!-- Mostrar datos -->
                <h5><?php echo $nombre; ?></h5>
                <p>IMC: <strong><?php echo $resultado; ?></strong></p>
                <p>Clasificación: <strong><?php echo $clasificacion; ?></strong></p>
            </div>

            <!-- Botones -->
            <div class="text-center">
                <button class="btn btn-warning" onclick="abrirModal()">Editar</button>
                <button class="btn btn-danger" onclick="limpiar()">Reiniciar</button>
            </div>
        <?php endif; ?>

    </div>
</div>

<!--  Modal (HTML + Bootstrap) -->

<div class="modal fade" id="modalEditar">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5>Editar datos</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <!-- Inputs que se llenan con JavaScript -->
        <input id="editNombre" class="form-control mb-2">
        <input id="editPeso" type="number" class="form-control mb-2">
        <input id="editEstatura" type="number" class="form-control mb-2">
      </div>

      <div class="modal-footer">
        <button class="btn btn-primary" onclick="guardarCambios()">Guardar</button>
      </div>

    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!--  Seccion JAVASCRIPT -->

<script>

// Función para abrir el modal y cargar datos actuales
function abrirModal(){
    let modal = new bootstrap.Modal(document.getElementById('modalEditar'));

    // Se insertan los valores actuales (PHP → JS)
    document.getElementById("editNombre").value = "<?php echo $nombre; ?>";
    document.getElementById("editPeso").value = "<?php echo $peso; ?>";
    document.getElementById("editEstatura").value = "<?php echo $estatura; ?>";

    modal.show();
}

// Función para guardar cambios desde el modal
function guardarCambios(){
    let nombre = document.getElementById("editNombre").value;
    let peso = document.getElementById("editPeso").value;
    let estatura = document.getElementById("editEstatura").value;

    // Crear formulario dinámico
    let form = document.createElement("form");
    form.method = "POST";

    form.innerHTML = `
        <input name="nombre" value="${nombre}">
        <input name="peso" value="${peso}">
        <input name="estatura" value="${estatura}">
    `;

    document.body.appendChild(form);
    form.submit();
}

// Función para limpiar datos
function limpiar(){
    window.location.href = "index.php";
}

</script>

</body>
</html>
    </body>
</html>
