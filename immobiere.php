<?php
include "pgtete.php";


?>

<div class="container px-4 py-5" id="featured-3">
  <h2 class="pb-2 border-bottom text-center">Veuillez choisir votre Milieu de travaille</h2>
  <?php
  include "securite.php";


  ?>
  <a href="index.php" class="btn btn-info" title="Retour aux pages Accueill"><i class="icofont-duotone icofont-angle-double-left"></i>Retour</a>
  <div class="row g-4 py-5 row-cols-1 row-cols-lg-3">
    <div class="feature col rounded">
      <div class="feature-icon bg-primary h1 w-25 h-25 bg-white">

        <i class="icofont-duotone icofont-groups"></i>
      </div>
      <h2>Bureau du personnel </h2>
      <a href="#" class="icon-link text-primary" style="text-decoration: none;" data-bs-toggle="modal" data-bs-target="#exampleModalDefault">

        ouvrir Bureau du personnel
      </a>
    </div>
    <div class="feature col">
      <div class="feature-icon bg-primary h1 w-25 h-25 bg-white">
        <img src="img/illustration-artistique_1156169-1265 (1).jpg" alt="" srcset="" width="50px" height="50px">
      </div>
      <h2> Bureau Domaine fonciére </h2>
      <a href="#" class="icon-link text-primary" style="text-decoration: none;" data-bs-toggle="modal" data-bs-target="#exampleModalDefault1">

        ouvrir Bureau Domaine fonciére
      </a>
    </div>
    <div class="feature col">
      <div class="feature-icon bg-primary h1 w-25 h-25 bg-white">
        <img src="img/notaria.jpg" alt="" srcset="" width="60px" height="60px">
      </div>
      <h2>Bureau Enregistrement et notariat</h2>
      <a href="#" class="icon-link text-primary" style="text-decoration: none;" data-bs-toggle="modal" data-bs-target="#exampleModalDefault2">


        ouvrir Bureau Enregistrement et notariat
      </a>
    </div>
    <div class="feature col">
      <div class="feature-icon bg-primary h1 w-25 h-25 bg-white">
        <img src="img/taxation.png" alt="" srcset="" width="50px" height="50px">
      </div>
      <h2> Bureau Taxation et Recouvrement</h2>
      <a href="#" class="icon-link text-primary" style="text-decoration: none;" data-bs-toggle="modal" data-bs-target="#exampleModalDefault3">


        ouvrir Bureau Taxation et Recouvrement
      </a>
    </div>
    <div class="feature col">
      <div class="feature-icon bg-primary h1 w-25 h-25 bg-white">

        <img src="img/conta.jpg" alt="" srcset="" width="50px" height="50px">
      </div>
      <h2> Bureau Contentieux</h2>
      <a href="#" class="icon-link text-primary" style="text-decoration: none;" data-bs-toggle="modal" data-bs-target="#exampleModalDefault4">

        ouvrir Bureau Contentieux
      </a>
    </div>
    <div class="feature col">
      <div class="feature-icon bg-primary h1 w-25 h-25 bg-white">

        <i class="icofont-duotone icofont-privacy h1"></i>
      </div>
      <h2> conservateur des Titres Immobiliers</h2>
      <p>ne que le Chef de Titre Immobiliers qui peut accepter dans cette Formulaire veuillez ne pas ouvrir cette menu .</p>
      <a href="#" class="icon-link" data-bs-toggle="modal" data-bs-target="#exampleModalDefault5">

        ouvrir Chef de Titre Immobiliers

      </a>
    </div>
  </div>
</div>
<div class="modal fade" id="exampleModalDefault" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Bureau du personnel </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="immobiere.php" method="post">
          <input type="password" name="mdp" id="" class="form-control" require>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Annuel</button>

        <input type="submit" name="conn" value="Connexion" class="btn btn-primary">
      </div>
      </form>
    </div>
  </div>
</div>
<div class="modal fade" id="exampleModalDefault1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"> Bureau Domaine fonciére
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="immobiere.php" method="post">
          <input type="password" name="mdp" id="" class="form-control" require>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Annuel</button>

        <input type="submit" name="conn1" value="Connexion" class="btn btn-primary">
      </div>
      </form>
    </div>
  </div>
</div>
<div class="modal fade" id="exampleModalDefault2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Bureau Enregistrement et notariat</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="immobiere.php" method="post">
          <input type="password" name="mdp" id="" class="form-control" require>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Annuel</button>

        <input type="submit" name="conn2" value="Connexion" class="btn btn-primary">
      </div>
      </form>
    </div>
  </div>
</div>
<div class="modal fade" id="exampleModalDefault3" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Bureau Taxation et Recouvrement</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="immobiere.php" method="post">
          <input type="password" name="mdp" id="" class="form-control" require>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Annuel</button>

        <input type="submit" name="conn3" value="Connexion" class="btn btn-primary">
      </div>
      </form>
    </div>
  </div>
</div>
<div class="modal fade" id="exampleModalDefault4" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Bureau Contentieux</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="immobiere.php" method="post">
          <input type="password" name="mdp" id="" class="form-control" require>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Annuel</button>

        <input type="submit" name="conn4" value="Connexion" class="btn btn-primary">
      </div>
      </form>
    </div>
  </div>
</div>
<div class="modal fade" id="exampleModalDefault5" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">conservateur des Titres Immobiliers</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="immobiere.php" method="post">
          <input type="password" name="mdp" id="" class="form-control" require>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Annuel</button>

        <input type="submit" name="conn5" value="Connexion" class="btn btn-primary">
      </div>
      </form>
    </div>
  </div>
</div>