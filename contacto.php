<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Descripcion de la pagina web">
  <title>Relaxation</title>
  <link rel="stylesheet" href="css/style.css">
   <script src="https://code.jquery.com/jquery-3.7.1.js"> </script>
</head>
<body>
<?php 
include("inc/arriba.php")
?>
<div class="fondo_azfu titu centrar ">
  <p class="ancho">
    Requesy Now 
  </p>
  
</div>
<div class="serv centrar ancho">
  <h4>Beautifully designed, print-ready massage gift certificate</h4>
  <br><br>
<p>Leave your personal data, phone, select the desirable service <br> and suitable time. Leave a request and check the email </p>

</div>
<div class="formulario" >
    <form id="formulario" class="form ancho"action="procesar.php" method="GET">
      <div class="form-part">
        <input id="correo" name="correo" type="email" placeholder="Enter your email:" required>
        <input id="tel" name="telefono" type="tel" placeholder="Enter your phone:" required pattern="[0-9]{10}">
      </div>

      <div class="form-part">
        <select required id="service" name="service">
          <option value="" disabled selected>Select services:</option>
          <option value="1">Consulting</option>
          <option value="2">Support</option>
          <option value="3">Design</option>
        </select>

        <select id="time" name="time" required>
          <option value="" disabled selected>Select time:</option>
          <option value="1">Morning</option>
          <option value="2">Afternoon</option>
          <option value="3">Evening</option>
        </select>
      </div>

      <button id="btn_env" type="button">Leave a Request</button>
    </form>
</div>
<br><br><br><br><br>
<?php 
include("inc/abajo.php");
?>
  <script>
  const links = document.querySelectorAll(".nav a");
  const current = window.location.pathname.split("/").pop(); // obtiene el nombre del archivo actual

  links.forEach(link => {
    if (link.getAttribute("href") === current) {
      link.classList.add("activo");
    }
  });
</script>
   <script>
  $("#btn_env").click(function() {
    if ($("#correo").val().trim() == "") {
      alert("Escribe tu correo");
      $("#correo").focus();
      return 0;
    }
    if (!$("#correo")[0].checkValidity()) {
      alert("Escribe bien el email---> Ejemplo: chirodrigo@gmail.com");
      $("#correo").focus();
      return 0;
    }
    if ($("#tel").val().trim() == "") {
      alert("Escribe tu celular");
      $("#tel").focus();
      return 0;
    }
    if (!$("#tel")[0].checkValidity()) {
      alert("Escribe un teléfono válido como: 9999478234");
      $("#tel").focus();
      return 0;
    }
   // Validación de selects
  if (!$("#service").val()) {
    alert("Selecciona tu área de interés");
    $("#service").focus();
    return;
  }
  if (!$("#time").val()) {
    alert("Selecciona un horario disponible");
    $("#time").focus();
    return;
  }

    // Envía el formulario
    document.getElementById("formulario").submit();
  });
</script>
</body>
</html>