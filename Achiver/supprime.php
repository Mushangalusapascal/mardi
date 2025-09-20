<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="icofont/icofont.css">
  <title>page Chef de Titre Immobiliers</title>
</head>

<body>
  <header class="fixed-top">
    <div class="collapse bg-dark" id="navbarHeader">
      <div class="container">
        <div class="row">
          <div class="col-sm-8 col-md-7 py-4">
            <div class=" btn-group text-white">
              <img src="img/IMG-20250321-WA0013.jpg" class="bi me-2 rounded-circle" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none" width="40" height="32">
              <p><strong class="fs-4 ">Cadastre</strong> <span>Tshopo</span></p>
            </div>

            <p class=" text-muted">
              Missions:
              Application et vulgarisation de la législation foncière et immobilière ;
              Notariat en matière foncière et cadastrale ;
              Gestion et octroi des titres immobiliers ;
              Lotissement en collaboration avec le ministère ayant l’aménagement du territoire, l’urbanisme et l’habitat dans ses attributions ;
              Octroi des parcelles de terre en vue de la mise en valeur.
            </p>
          </div>
          <div class="col-sm-4 offset-md-1 py-4">
            <h4 class="text-white">Option</h4>
            <ul class="list-unstyled">
              <li><a href="bgenera.php" class="text-white">Bureau Services Géneraux </a></li>
              <li><a href="btechnique.php" class="text-white">Bureau Technique</a></li>
              <li><a href="bdocument.php" class="text-white">Bureau Documentation</a></li>
              <li><a href="bfiscal.php" class="text-white">Bureau Fiscal</a></li>
              <li><a href="bpolice.php" class="text-white">Bureau Police Foncière</a></li>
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
  <section class="container" style="margin-top: 80px;">
    <h1>Notification</h1>
    <div class="my-3 p-3 bg-body rounded shadow-sm">
      <?php

      include 'BD/Data.php';
      $prendre = $db->prepare('SELECT * FROM tdomaine');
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
                <form action="" method="post">
                  <strong class="text-gray-dark">Demande de Terre</strong>
                  <input type="hidden" name="cle" value="<?php echo $infor['DEMANDE_TERRE']; ?>">
                  <input type="submit" value="Supprime" name="Supr" class="btn btn-outline-success ">
                </form>
              </div>
            </div>
          </div>
      <?php
        }
      } else {
        echo '
                  <div class="row">
                  <div style="width: 900px; height: 100px;" class="alert alert-danger text-center col-sm-5 col-md-4 h2">
                  <i class="icofont-duotone icofont-database "></i> on qui information trouve dans la base de données 
                  </div></div> ';
      }



      ?>
    </div>
    <div class="my-3 p-3 bg-body rounded shadow-sm">
      <?php

      include 'BD/Data.php';
      $prendre = $db->prepare('SELECT * FROM tdocumentation');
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
                  <form action="" method="post">
                    <strong class="text-gray-dark">PV d'Audition</strong>
                    <input type="hidden" name="cle1" value="<?php echo $infor['CROQUIS']; ?>">
                    <input type="submit" value="Supprime" name="Supr1" class="btn btn-outline-success ">
                  </form>
                </div>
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
                  <form action="" method="post">
                    <strong class="text-gray-dark">Fiche Cadastrale</strong>
                    <input type="hidden" name="cle3" value="<?php echo $infor['CADASTRE']; ?>">
                    <input type="submit" value="Supprime" name="Supr3" class="btn btn-outline-success ">
                  </form>
                </div>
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
                  <form action="" method="post">
                    <strong class="text-gray-dark">Note d'usage</strong>
                    <input type="hidden" name="cle3" value="<?php echo $infor['FILLE_USAGE']; ?>">
                    <input type="submit" value="Supprime" name="Supr3" class="btn btn-outline-success ">
                  </form>
                </div>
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
                  <form action="" method="post">
                    <strong class="text-gray-dark">Fiche Parcellaire</strong>
                    <input type="hidden" name="cle3" value="<?php echo $infor['PARCELLAIRE']; ?>">
                    <input type="submit" value="Supprime" name="Supr3" class="btn btn-outline-success ">
                  </form>
                </div>
              </div>
            </div>
          </div>

      <?php
        }
      } else {
        echo '
                  <div class="row">
                  <div style="width: 900px; height: 100px;" class="alert alert-danger text-center col-sm-5 col-md-4 h2">
                  <i class="icofont-duotone icofont-database "></i> on qui information trouve dans la base de données 
                  </div></div> ';
      }



      ?>

    </div>
    <?php

    if (isset($_POST['Supr'])) {
      $mot = htmlentities(trim($_POST['cle']));
      include 'BD/Data.php';
      $supprime = $db->prepare('DELETE FROM tdomaine WHERE DEMANDE_TERRE=?');
      $supprime->execute(array($mot));
      echo '<div style="width: 900px; height: 100px;" class="alert alert-danger text-center container h2">
                  <i class="icofont-duotone icofont-database "></i>c etait information et supprime dans notre base de données</div>';
    }

    ?>
    <?php

    if (isset($_POST['Supr1'])) {
      $mot1 = htmlentities(trim($_POST['cle1']));
      include 'BD/Data.php';
      $supprime = $db->prepare('DELETE FROM tdocumentation WHERE CROQUIS=?');
      $supprime->execute(array($mot1));
      echo '<div style="width: 900px; height: 100px;" class="alert alert-danger text-center container h2">
                  <i class="icofont-duotone icofont-database "></i>c etait information et supprime dans notre base de données</div>';
    }

    ?>
    <?php

    if (isset($_POST['Supr2'])) {
      $mot2 = htmlentities(trim($_POST['cle2']));
      include 'BD/Data.php';
      $supprime = $db->prepare('DELETE FROM tdocumentation WHERE CADASTRE=?');
      $supprime->execute(array($mot2));
      echo '<div style="width: 900px; height: 100px;" class="alert alert-danger text-center container h2">
                  <i class="icofont-duotone icofont-database "></i>c etait information et supprime dans notre base de données</div>';
    }

    ?>
    <?php

    if (isset($_POST['Supr3'])) {
      $mot3 = htmlentities(trim($_POST['cle3']));
      include 'BD/Data.php';
      $supprime = $db->prepare('DELETE FROM tdocumentation WHERE FILLE_USAGE=?');
      $supprime->execute(array($mot3));
      echo '<div style="width: 900px; height: 100px;" class="alert alert-danger text-center container h2">
                  <i class="icofont-duotone icofont-database "></i>c etait information et supprime dans notre base de données</div>';
    }

    ?>
    <?php

    if (isset($_POST['Supr4'])) {
      $mot4 = htmlentities(trim($_POST['cle4']));
      include 'BD/Data.php';
      $supprime = $db->prepare('DELETE FROM tdocumentation WHERE PARCELLAIRE=?');
      $supprime->execute(array($mot4));
      echo '<div style="width: 900px; height: 100px;" class="alert alert-danger text-center container h2">
                  <i class="icofont-duotone icofont-database "></i>c etait information et supprime dans notre base de données</div>';
    }

    ?>
  </section>
  <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>