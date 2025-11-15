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
<div class="fondo_azfu titu centrar ">
  <p class="ancho">
    We bring the best <br> massages to You
  </p>
</div>
<div class="serv ancho">
  <h4>Easy online bookings and redemption</h4>
  <br><br>
<p>If you don't have any time to book the service on the phone, then use out marvelous online booking. All you need is just pick the available and appropriate service, the free time and a therapist. Then fill the contact form and that's all.
<br><br><br>
The redemption is pretty simple, you can call off the service or adjourn it in a 1 day before the procedure. Use it for your comfort.</p>
<br><br><br>
  <h4>Beautifully designed, print-ready massage gift certificate</h4>
  <br><br>
<p>Are you bored of the usual gifts and something brand-new? Check-out our stunning gift certificates that are designed in a few variations and can fit any needs. The certificates are oriented on the various prices and services. Enjoy the opportunities.</p>
<div class="centrar"><h2 >
  Are You a Qualified <br> Massage Therapist?
</h2>
<p >Become a high-quality therapist with SpaNiol <br></p>
<a class="btn2_verde" href="#">Book Now</a></div>

</div>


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