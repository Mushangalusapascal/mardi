<?php
require 'BD/Data.php';

if (!empty($_FILES)) {
  $file_name1 = $_FILES['fille_travaux']['name'];
  $file_extension1 = strrchr($file_name1, ".");
  $file_tmp_name1 = $_FILES['fille_travaux']['tmp_name'];
  $file_dest1 = 'TRAVAUX/' . $file_name1;
  $extensions_autorisees1 = array('.pdf', '.PDF');
  if (in_array($file_extension1, $extensions_autorisees1)) {
    if (move_uploaded_file($file_tmp_name1, $file_dest1)) {
      $req = $db->prepare('INSERT INTO  	tdomaine(DEMANDE_TRAVAUX) VALUES(?)');
      $req->execute(array($file_name1));
      $message =  '<p class="alert alert-success fz-14"><i class="icofont-duotone icofont-publish h1"></i>fichier envoye avec suces</p>';
    } else {
      $message = '<p class="alert alert-danger fz-14"><i class="icofont-duotone icofont-smiley-sad h1"></i>une erreur est survenue lors</p>';
    }
  } else {

    $message = '<p class="alert alert-primary fz-14"><i class="icofont-duotone icofont-warning-circle h1"></i>Seuls les fichiers PDF sont autorisés</p>';
  }
}

?>
<?php
include "../pgtete.php";
?>
<title>Bureau du Domaine fonciére</title>
<style>
  .bd-placeholder-img {
    font-size: 1.125rem;
    text-anchor: middle;
    -webkit-user-select: none;
    -moz-user-select: none;
    user-select: none;
  }

  @media (min-width: 768px) {
    .bd-placeholder-img-lg {
      font-size: 3.5rem;
    }
  }
</style>

<header class="fixed-top">
  <div class="collapse bg-dark" id="navbarHeader">
    <div class="container">
      <div class="row">
        <div class="col-sm-8 col-md-7 py-4">
          <div class=" btn-group text-white">
            <img src="img/IMG-20250321-WA0013.jpg" class="bi me-2 rounded-circle" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none" width="40" height="32">
            <p><strong class="fs-4 ">Cadastre</strong> <span>Tshopo</span></p>
          </div>


        </div>
        <div class="col-sm-4 offset-md-1 py-4">
          <h4 class="text-white">Option</h4>
          <ul class="list-unstyled">
            <li><a href="bureau_du_domaine_fonciere.php" class="text-white">Notification</a></li>
            <li><a href="Terre.php" class="text-white">Demande de Terre </a></li>
            <li><a href="travaux.php" class="text-white">Demande des travaux </a></li>
            <li><a href="dossier.php" class="text-white">Autres élèments du dossier </a></li>
            <li><a href="location.php" class="text-white">Contrat de location </a></li>
            <li><a href="occupation.php" class="text-white">Contrat d'occupation Provisiore </a></li>
            <li><a href="perfetuelle.php" class="text-white">concession pérfétuelle </a></li>
            <li><a href="hypotheque.php" class="text-white">Hypotheque </a></li>
            <li><a href="emphyteose.php" class="text-white">contrat d'Emphytéose </a></li>
            <li><a href="usufruit.php" class="text-white">contrat Usufruit </a></li>
            <li><a href="precaire.php" class="text-white">contrat Précaire </a></li>
            <li> <a href="../index.php" class="btn btn-danger">Se-Deconnecte</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
  <div class="navbar navbar-dark bg-dark shadow-sm">
    <div class="container">
      <a href="#" class="navbar-brand d-flex align-items-center">
        <img src="img/IMG-20250321-WA0013.jpg" class="bi me-2 rounded-circle" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none" width="40" height="32">
        <p><strong class="fs-4 text-muted">Cadastre</strong> <span>Tshopo</span></p>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarHeader" aria-controls="navbarHeader" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>
  </div>
</header>
<div class="row" style="margin-top: 80px;">
  <Div class="col-3">

  </Div>
  <Div class="col-7 col-md-5">
    <?php
    if (isset($message)) {
      echo "$message";
    }
    ?>
    <form action="" method="post" enctype="multipart/form-data">
      <p class="mb-3">Demande des travaux</p>

      <input type="file" name="fille_travaux" class="form-control">
      <input type="submit" name="sms2" value="Envoye" class="btn btn-primary">

    </form>

  </div>
  <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
  </body>

  </html>