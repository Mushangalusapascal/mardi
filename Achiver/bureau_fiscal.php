<?php

require 'BD/Data.php';

if (!empty($_FILES)) {
  $file_name = $_FILES['fille_pv']['name'];
  $file_name1 = $_FILES['fille_rapport']['name'];

  $file_extension = strrchr($file_name, ".");
  $file_extension1 = strrchr($file_name1, ".");

  $file_tmp_name = $_FILES['fille_pv']['tmp_name'];
  $file_tmp_name1 = $_FILES['fille_rapport']['tmp_name'];

  $file_dest = 'PV_EXPERTIRE/' . $file_name;
  $file_dest1 = 'RAPPORT_EXPERTIRE/' . $file_name1;

  $extensions_autorisees = array('.pdf', '.PDF');
  $extensions_autorisees1 = array('.pdf', '.PDF');
  if (in_array($file_extension, $extensions_autorisees) && in_array($file_extension1, $extensions_autorisees1)) {
    if (move_uploaded_file($file_tmp_name, $file_dest) && move_uploaded_file($file_tmp_name1, $file_dest1)) {
      $req = $db->prepare('INSERT INTO  tfociere(PV_EXPERTIRE,RAPPORT) VALUES(?,?)');
      $req->execute(array($file_name, $file_name1));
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

<header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
  <div class=" btn-group text-white">
    <img src="img/IMG-20250321-WA0013.jpg" class="bi me-2 rounded-circle" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none" width="40" height="32">
    <p><strong class="fs-4">Cadastre</strong> <span>Kisangani-Nord</span></p>
  </div>
  <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"> <a href="index.php" class="btn btn-danger">Se-Connecte</a></span>
  </button>
  <div class="navbar-nav">
    <div class="nav-item text-nowrap">
      <a href="../index.php" class="btn btn-danger">Se-Deconnecte</a>
    </div>
  </div>
</header>
<div class="container">
  <?php
  if (isset($message)) {
    echo "$message";
  }
  ?>
  <nav>
    <div class="nav nav-tabs mb-3" id="nav-tab" role="tablist">
      <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true"> <i class="icofont-duotone icofont-notification h3"></i>Notification de Domaine fonciére</button>
      <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false"><i class="icofont-duotone icofont-envelope h3"></i>Formulaire d'envoye</button>
    </div>
  </nav>
  <div class="container">
    <div class="tab-content" id="nav-tabContent">
      <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
        <div class="my-3 p-3 bg-body rounded shadow-sm">
          <?php

          include 'BD/Data.php';
          $prendre = $db->prepare('SELECT * FROM tfociere');
          $prendre->execute(array());
          $n = $prendre->rowcount();
          if ($n >= 1) {

            while ($infor = $prendre->fetch()) {
          ?>
              <div class="d-flex text-muted pt-3">
                <svg class="bd-placeholder-img flex-shrink-0 me-2 rounded" width="32" height="32" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: 32x32" preserveAspectRatio="xMidYMid slice" focusable="false">
                  <title>Placeholder</title>
                  <rect width="100%" height="100%" fill="#007bff" /><text x="50%" y="50%" fill="#007bff" dy=".3em">32x32</text>
                </svg>

                <div class="pb-3 mb-0 small lh-sm border-bottom w-100">
                  <div class="d-flex justify-content-between">
                    <strong class="text-gray-dark">PV d'Expertise</strong>
                    <a href="PV_EXPERTIRE/<?php echo $infor['PV_EXPERTIRE']; ?>">Voir le dossier</a>
                  </div>
                  <span class="d-block">Bureau Fiscal</span>
                </div>
              </div>
              <div class="d-flex text-muted pt-3">
                <svg class="bd-placeholder-img flex-shrink-0 me-2 rounded" width="32" height="32" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: 32x32" preserveAspectRatio="xMidYMid slice" focusable="false">
                  <title>Placeholder</title>
                  <rect width="100%" height="100%" fill="#007bff" /><text x="50%" y="50%" fill="#007bff" dy=".3em">32x32</text>
                </svg>

                <div class="pb-3 mb-0 small lh-sm border-bottom w-100">
                  <div class="d-flex justify-content-between">
                    <strong class="text-gray-dark">Rapport</strong>
                    <a href="RAPPORT_EXPERTIRE/<?php echo $infor['RAPPORT']; ?>">Voir le dossier</a>
                  </div>
                  <span class="d-block">Bureau Fiscal</span>
                </div>
              </div>
          <?php
            }
          } else {
            echo '<div style="width: 900px; height: 100px;" class="alert alert-danger text-center container h2">
                  <i class="icofont-duotone icofont-database "></i> on qui information trouve dans la base de données 
                  </div> ';
          }



          ?>
          <small class="d-block text-end mt-3">
            <i class="icofont-duotone icofont-tags-squared h3"></i><a href="#">demande de Signature......</a>
          </small>
        </div>
      </div>
      <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
        <div class="row">
          <div class="col-xm-4 col-xxl-4">
            <form action="" method="post" enctype="multipart/form-data">
              <p class="">PV d'Expertise</p>
              <input type="file" name="fille_pv" class="form-control mb-3">
              <p class="">Rapport</p>
              <input type="file" name="fille_rapport" class="form-control mb-3">
              <input type="submit" name="envoye" value="Envoye" class="w-25 btn btn-primary">
            </form>
          </div>
        </div>

      </div>

    </div>
  </div>
</div>