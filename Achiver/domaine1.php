<?php


if (!empty($_FILES)) {
  $file_name1 = $_FILES['fille_travaux']['name'];
  $file_extension1 = strrchr($file_name1, ".");
  $file_tmp_name1 = $_FILES['fille_travaux']['tmp_name'];
  $file_dest1 = 'TRAVAUX/' .$file_name1;
  $extensions_autorisees1 = array('.pdf', '.PDF');
  if (in_array($file_extension1, $extensions_autorisees1)) {
    if (move_uploaded_file($file_tmp_name1, $file_dest1)) {
      $req = $db->prepare('INSERT INTO  	tdomaine(DEMANDE_TRAVAUX) VALUES(?)');
      $req->execute(array($file_name1));
      $message1=  '<p class="alert alert-success fz-14"><i class="icofont-duotone icofont-publish h1"></i>fichier envoye avec suces</p>';
    }else {
      $message1= '<p class="alert alert-danger fz-14"><i class="icofont-duotone icofont-smiley-sad h1"></i>une erreur est survenue lors</p>';
    }
  } else {

    $message1= '<p class="alert alert-primary fz-14"><i class="icofont-duotone icofont-warning-circle h1"></i>Seuls les fichiers PDF sont autorisés</p>';
  }
}

?>