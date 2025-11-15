<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Descripcion de la pagina web">
  <title>Relaxation</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php 
include("inc/arriba.php")
?>
<div class="img_relax centrar">
  <div class="tex_relax ancho">
    <h1>Relaxation</h1>
    <p>Come to us right now</p>
    <a class="btn2_verde" href="#">Book Now</a>
  </div>
</div>
  <br>
  <div class="tex ancho centrar">
    <h2>Plunge into the world of <br><br> relaxation with us</h2>
    <br><br>
    <p>We invite you to visit the spa paradise and feel the power of relaxation.<br> The unique experts will do their best for you.</p>
  </div>
  <div class="cajas ancho">
    <div class="cja">
      <img src="img/foto1.jpg" alt="">
      <br><br>
      <h3>High-quality services</h3>
      <br>
      <p>The best receptionists will put you through the world of politeness, professaiinalism, deep calmness and high-qulity services.</p>
    </div>
    <div class="cja">
            <img src="img/foto2.jpg" alt="">
      <br><br>
      <h3>Paradise atmosphere</h3>
      <br>
      <p>Feel the wonderfull atmosphere of beauty, pleasant colors, tasty aromas and feel free to have a relax.</p>
    </div>
    <div class="cja">
                  <img src="img/foto3.jpg" alt="">
      <br><br>
      <h3>Massage to any taste</h3>
      <br>
      <p>Get the qualified treatment in a most preferable way. Trust our experts and experience the best massage.</p>
    </div>
    </div>
    <br><br><br><br>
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
</body>
</html>