<?php
require 'BD/Data.php';



?>
<?php
include "../pgtete.php";
?>

<title>Bureau du Domaine fonciére</title>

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
<div class="container-fluid" style="margin-top: 80px;">


  <div class="row">
    <Div class="col-3">

    </Div>
    <Div class="col-7">

      <?php

      include 'BD/Data.php';
      $prendre = $db->prepare('SELECT * FROM tdomaine');
      $prendre->execute(array());
      $n = $prendre->rowcount();
      if ($n >= 1) {

        while ($infor = $prendre->fetch()) {
      ?>
          <div class="my-3 p-3 bg-body rounded shadow-sm">
            <div class="d-flex text-muted pt-3">
              <svg class="bd-placeholder-img flex-shrink-0 me-2 rounded" width="32" height="32" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: 32x32" preserveAspectRatio="xMidYMid slice" focusable="false">
                <title>Placeholder</title>
                <rect width="100%" height="100%" fill="#007bff" /><text x="50%" y="50%" fill="#007bff" dy=".3em">32x32</text>
              </svg>

              <div class="pb-3 mb-0 small lh-sm border-bottom w-100">
                <div class="d-flex justify-content-between">
                  <strong class="text-gray-dark">Demande de Terre</strong>
                  <a href="TERRE/<?php echo $infor['DEMANDE_TERRE']; ?>">Voir le dossier</a>
                </div>
                <span class="d-block">Domaine fonciére</span>
              </div>
            </div>
          </div>
          <div class="my-3 p-3 bg-body rounded shadow-sm">
            <div class="d-flex text-muted pt-3">
              <svg class="bd-placeholder-img flex-shrink-0 me-2 rounded" width="32" height="32" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: 32x32" preserveAspectRatio="xMidYMid slice" focusable="false">
                <title>Placeholder</title>
                <rect width="100%" height="100%" fill="#007bff" /><text x="50%" y="50%" fill="#007bff" dy=".3em">32x32</text>
              </svg>

              <div class="pb-3 mb-0 small lh-sm border-bottom w-100">
                <div class="d-flex justify-content-between">
                  <strong class="text-gray-dark">Demande des travaux</strong>
                  <a href="TERRE/<?php echo $infor['DEMANDE_TERRE']; ?>">Voir le dossier</a>
                </div>
                <span class="d-block">Domaine fonciére</span>
              </div>
            </div>
          </div>
          <div class="my-3 p-3 bg-body rounded shadow-sm">
            <div class="d-flex text-muted pt-3">
              <svg class="bd-placeholder-img flex-shrink-0 me-2 rounded" width="32" height="32" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: 32x32" preserveAspectRatio="xMidYMid slice" focusable="false">
                <title>Placeholder</title>
                <rect width="100%" height="100%" fill="#007bff" /><text x="50%" y="50%" fill="#007bff" dy=".3em">32x32</text>
              </svg>

              <div class="pb-3 mb-0 small lh-sm border-bottom w-100">
                <div class="d-flex justify-content-between">
                  <strong class="text-gray-dark">Autres élèments du dossier</strong>
                  <a href="TERRE/<?php echo $infor['DEMANDE_TERRE']; ?>">Voir le dossier</a>
                </div>
                <span class="d-block">Domaine fonciére</span>
              </div>
            </div>
          </div>
          <div class="my-3 p-3 bg-body rounded shadow-sm">
            <div class="d-flex text-muted pt-3">
              <svg class="bd-placeholder-img flex-shrink-0 me-2 rounded" width="32" height="32" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: 32x32" preserveAspectRatio="xMidYMid slice" focusable="false">
                <title>Placeholder</title>
                <rect width="100%" height="100%" fill="#007bff" /><text x="50%" y="50%" fill="#007bff" dy=".3em">32x32</text>
              </svg>

              <div class="pb-3 mb-0 small lh-sm border-bottom w-100">
                <div class="d-flex justify-content-between">
                  <strong class="text-gray-dark">Contrat de location </strong>
                  <a href="TERRE/<?php echo $infor['DEMANDE_TERRE']; ?>">Voir le dossier</a>
                </div>
                <span class="d-block">Domaine fonciére</span>
              </div>
            </div>
          </div>
          <div class="my-3 p-3 bg-body rounded shadow-sm">
            <div class="d-flex text-muted pt-3">
              <svg class="bd-placeholder-img flex-shrink-0 me-2 rounded" width="32" height="32" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: 32x32" preserveAspectRatio="xMidYMid slice" focusable="false">
                <title>Placeholder</title>
                <rect width="100%" height="100%" fill="#007bff" /><text x="50%" y="50%" fill="#007bff" dy=".3em">32x32</text>
              </svg>

              <div class="pb-3 mb-0 small lh-sm border-bottom w-100">
                <div class="d-flex justify-content-between">
                  <strong class="text-gray-dark">Contrat d'occupation Provisiore</strong>
                  <a href="TERRE/<?php echo $infor['DEMANDE_TERRE']; ?>">Voir le dossier</a>
                </div>
                <span class="d-block">Domaine fonciére</span>
              </div>
            </div>
          </div>
          <div class="my-3 p-3 bg-body rounded shadow-sm">
            <div class="d-flex text-muted pt-3">
              <svg class="bd-placeholder-img flex-shrink-0 me-2 rounded" width="32" height="32" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: 32x32" preserveAspectRatio="xMidYMid slice" focusable="false">
                <title>Placeholder</title>
                <rect width="100%" height="100%" fill="#007bff" /><text x="50%" y="50%" fill="#007bff" dy=".3em">32x32</text>
              </svg>

              <div class="pb-3 mb-0 small lh-sm border-bottom w-100">
                <div class="d-flex justify-content-between">
                  <strong class="text-gray-dark">concession pérfétuelle</strong>
                  <a href="TERRE/<?php echo $infor['DEMANDE_TERRE']; ?>">Voir le dossier</a>
                </div>
                <span class="d-block">Domaine fonciére</span>
              </div>
            </div>
          </div>
          <div class="my-3 p-3 bg-body rounded shadow-sm">
            <div class="d-flex text-muted pt-3">
              <svg class="bd-placeholder-img flex-shrink-0 me-2 rounded" width="32" height="32" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: 32x32" preserveAspectRatio="xMidYMid slice" focusable="false">
                <title>Placeholder</title>
                <rect width="100%" height="100%" fill="#007bff" /><text x="50%" y="50%" fill="#007bff" dy=".3em">32x32</text>
              </svg>

              <div class="pb-3 mb-0 small lh-sm border-bottom w-100">
                <div class="d-flex justify-content-between">
                  <strong class="text-gray-dark">Hypotheque</strong>
                  <a href="TERRE/<?php echo $infor['DEMANDE_TERRE']; ?>">Voir le dossier</a>
                </div>
                <span class="d-block">Domaine fonciére</span>
              </div>
            </div>
          </div>
          <div class="my-3 p-3 bg-body rounded shadow-sm">
            <div class="d-flex text-muted pt-3">
              <svg class="bd-placeholder-img flex-shrink-0 me-2 rounded" width="32" height="32" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: 32x32" preserveAspectRatio="xMidYMid slice" focusable="false">
                <title>Placeholder</title>
                <rect width="100%" height="100%" fill="#007bff" /><text x="50%" y="50%" fill="#007bff" dy=".3em">32x32</text>
              </svg>

              <div class="pb-3 mb-0 small lh-sm border-bottom w-100">
                <div class="d-flex justify-content-between">
                  <strong class="text-gray-dark">contrat d'Emphytéose</strong>
                  <a href="TERRE/<?php echo $infor['DEMANDE_TERRE']; ?>">Voir le dossier</a>
                </div>
                <span class="d-block">Domaine fonciére</span>
              </div>
            </div>
          </div>
          <div class="my-3 p-3 bg-body rounded shadow-sm">
            <div class="d-flex text-muted pt-3">
              <svg class="bd-placeholder-img flex-shrink-0 me-2 rounded" width="32" height="32" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: 32x32" preserveAspectRatio="xMidYMid slice" focusable="false">
                <title>Placeholder</title>
                <rect width="100%" height="100%" fill="#007bff" /><text x="50%" y="50%" fill="#007bff" dy=".3em">32x32</text>
              </svg>

              <div class="pb-3 mb-0 small lh-sm border-bottom w-100">
                <div class="d-flex justify-content-between">
                  <strong class="text-gray-dark">contrat Usufruit</strong>
                  <a href="TERRE/<?php echo $infor['DEMANDE_TERRE']; ?>">Voir le dossier</a>
                </div>
                <span class="d-block">Domaine fonciére</span>
              </div>
            </div>
          </div>
          <div class="my-3 p-3 bg-body rounded shadow-sm">
            <div class="d-flex text-muted pt-3">
              <svg class="bd-placeholder-img flex-shrink-0 me-2 rounded" width="32" height="32" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: 32x32" preserveAspectRatio="xMidYMid slice" focusable="false">
                <title>Placeholder</title>
                <rect width="100%" height="100%" fill="#007bff" /><text x="50%" y="50%" fill="#007bff" dy=".3em">32x32</text>
              </svg>

              <div class="pb-3 mb-0 small lh-sm border-bottom w-100">
                <div class="d-flex justify-content-between">
                  <strong class="text-gray-dark">contrat Précaire</strong>
                  <a href="TERRE/<?php echo $infor['DEMANDE_TERRE']; ?>">Voir le dossier</a>
                </div>
                <span class="d-block">Domaine fonciére</span>
              </div>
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


</div>
</Div>
</div>
</div>