<?php
include "../pgtete.php";
?>
<title>page Chef de Titre Immobiliers</title>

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
            <li><a href="impersonnel.php" class="text-white">Bureau du personnel</a></li>
            <li><a href="imdomaine.php" class="text-white"> Bureau Domaine fonciére</a></li>
            <li><a href="imenregistrement.php" class="text-white">Bureau Enregistrement et notariat</a></li>
            <li><a href="imtexation.php" class="text-white">Bureau Taxation et Recouvremen</a></li>
            <li><a href="imcontentieux.php" class="text-white">Bureau Contentieux</a></li>
            <li><a href="../immobiere.php" class="text-white"><i class="icofont-duotone icofont-sign-in"></i>Quitter le Programme</a></li>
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
  <h1>Tous les Notifications</h1>
  <div class="my-3 p-3 bg-body rounded shadow-sm">
    <?php

    include 'BD/Data.php';
    $prendre = $db->prepare('SELECT * FROM tdivision_personnel');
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
              <strong class="text-gray-dark">Rapport</strong>
              <form action="" method="post">
                <input type="hidden" name="cle" value="<?php echo $infor['RAPPORT_DIVISION']; ?>">
                <a href="DIVISIONPERONNEL/<?php echo $infor[' RAPPORT_DIVISION']; ?>">Voir le dossier</a>


            </div>
            <span class="d-block">Domaine fonciére</span>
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
    <small class="d-block text-end mt-3 ">
      <div class="btn-group bg-primary">
        <i class="icofont-duotone icofont-purge h3 "></i><input type="submit" value="Supprime" name="Supr" class="btn btn-primary">

      </div>
    </small>
    </form>
    <?php

    include 'BD/Data.php';
    $prendre = $db->prepare('SELECT * FROM tenregistrement');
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
              <strong class="text-gray-dark">Certificat d'enregistrement</strong>
              <form action="" method="post">
                <input type="hidden" name="cle1" value="<?php echo $infor['CERTIFICA']; ?>">
                <a href="CERTIFICA/<?php echo $infor['CERTIFICA']; ?>">Voir le dossier</a>


            </div>
            <span class="d-block">Domaine fonciére</span>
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
    <small class="d-block text-end mt-3 ">
      <div class="btn-group bg-primary">
        <i class="icofont-duotone icofont-purge h3 "></i><input type="submit" value="Supprime" name="Supr1" class="btn btn-primary">

      </div>
    </small>
    </form>
    <?php

    include 'BD/Data.php';
    $prendre = $db->prepare('SELECT * FROM ttaxation');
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
              <strong class="text-gray-dark">Demande de Terre</strong>
              <form action="" method="post">
                <input type="hidden" name="cle2" value="<?php echo $infor['BORDEREAU']; ?>">
                <a href="BORDEREAU/<?php echo $infor['BORDEREAU']; ?>">Voir le dossier</a>

            </div>
            <span class="d-block">Domaine fonciére</span>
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
    <small class="d-block text-end mt-3 ">
      <div class="btn-group bg-primary">
        <i class="icofont-duotone icofont-purge h3 "></i><input type="submit" value="Supprime" name="Supr2" class="btn btn-primary">

      </div>
    </small>
    </form>
    <?php

    include 'BD/Data.php';
    $prendre = $db->prepare('SELECT * FROM tcontentieux');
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
                <input type="hidden" name="cle3" value="<?php echo $infor['PV']; ?>">
                <div class="d-flex justify-content-between">
                  <strong class="text-gray-dark">PV d'Audition</strong>
                  <a href="PV/<?php echo $infor['PV']; ?>">Voir le dossier</a>
                </div>
                <div class="d-flex justify-content-between">
                  <strong class="text-gray-dark">Rapport</strong>
                  <input type="hidden" name="cle4" value="<?php echo $infor['RAPPORT']; ?>">
                  <a href="RAPPORT/<?php echo $infor['RAPPORT']; ?>">Voir le dossier</a>
                </div>
            </div>
            <span class="d-block">Domaine fonciére</span>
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
    <small class="d-block text-end mt-3 ">
      <div class="btn-group bg-primary">
        <i class="icofont-duotone icofont-purge h3 "></i><input type="submit" value="Supprime" name="Supr3" class="btn btn-primary">

      </div>
    </small>
    </form>


  </div>
</section>
<?php

if (isset($_POST['Supr'])) {
  $mot = htmlentities(trim($_POST['cle']));
  include 'BD/Data.php';
  $supprime = $db->prepare('DELETE FROM tdomaine WHERE DEMANDE_TERRE=?');
  $supprime->execute(array($mot));
  echo "<p class='text-dark alert alert-danger alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-purge h1'></i> c etait information et supprime dans notre Data!!!!</p>  ";
}

?>
<?php

if (isset($_POST['Supr1'])) {
  $mot = htmlentities(trim($_POST['cle1']));
  include 'BD/Data.php';
  $supprime = $db->prepare('DELETE FROM tenregistrement WHERE CERTIFICA=?');
  $supprime->execute(array($mot));
  echo "<p class='text-dark alert alert-danger alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-purge h1'></i> c etait information et supprime dans notre Data!!!!</p>  ";
}

?>
<?php

if (isset($_POST['Supr2'])) {
  $mot = htmlentities(trim($_POST['cle2']));
  include 'BD/Data.php';
  $supprime = $db->prepare('DELETE FROM ttaxation WHERE BORDEREAU=?');
  $supprime->execute(array($mot));
  echo "<p class='text-dark alert alert-danger alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-purge h1'></i> c etait information et supprime dans notre Data!!!!</p>  ";
}

?>
<?php

if (isset($_POST['Supr3'])) {
  $mot1 = htmlentities(trim($_POST['cle3']));
  $mot2 = htmlentities(trim($_POST['cle4']));
  include 'BD/Data.php';
  $supprime = $db->prepare('DELETE FROM tcontentieux WHERE PV=? AND RAPPORT=?');
  $supprime->execute(array($mot1, $mot2));
  echo "<p class='text-dark alert alert-danger alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-purge h1'></i> c etait information et supprime dans notre Data!!!!</p>  ";
}

?>