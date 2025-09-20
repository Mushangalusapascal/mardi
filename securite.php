<?php
if (isset($_POST['conn'])) {
    $mdp = htmlentities(trim($_POST['mdp']));
    include "Achiver/BD/Data.php";
    $c = $db->prepare("SELECT * FROM user WHERE MDP=?");
    $c->execute(array($mdp));
    $i = $c->rowcount();
    if ($i == 1) {
        $infos = $c->fetch();
        $_SESSION['ID'] = $infos['ID'];
        $_SESSION['FONCTION'] = $infos['FONCTION'];
        $_SESSION['MDP'] = $infos['MDP'];
        echo "<p class='text-dark alert alert-primary alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-smiley h1'></i> l'Utilisateur  Connecte</p>  "; // 2
        header('refresh:2 ;Achiver/bureau_du_personnel.php');
    } else {
        echo "<p class='text-dark alert alert-danger alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-warning-circle h1'></i> Cet utilisateur n'est pas reconnu par notre Data!</p>  "; // 2
        header('refresh:2 ;immobiere.php');
    }
}
?>
<?php
if (isset($_POST['conn1'])) {
    $mdp = htmlentities(trim($_POST['mdp']));
 include "Achiver/BD/Data.php";
    $c = $db->prepare("SELECT * FROM user WHERE MDP=?");
    $c->execute(array($mdp));
    $i = $c->rowcount();
    if ($i == 1) {
        $infos = $c->fetch();
        $_SESSION['ID'] = $infos['ID'];
        $_SESSION['FONCTION'] = $infos['FONCTION'];
        $_SESSION['MDP'] = $infos['MDP'];
       echo "<p class='text-dark alert alert-primary alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-smiley h1'></i> l'Utilisateur  Connecte</p>  "; // 2
        header('refresh:2 ;Achiver/bureau_du_domaine_fonciere.php');
    } else {
       echo "<p class='text-dark alert alert-danger alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-warning-circle h1'></i> Cet utilisateur n'est pas reconnu par notre Data!</p>  "; // 2
    header('refresh:2 ;immobiere.php');
    }
}
?>
<?php
if (isset($_POST['conn2'])) {
    $mdp = htmlentities(trim($_POST['mdp']));
   include "Achiver/BD/Data.php";
    $c = $db->prepare("SELECT * FROM user WHERE MDP=?");
    $c->execute(array($mdp));
    $i = $c->rowcount();
    if ($i == 1) {
        $infos = $c->fetch();
        $_SESSION['ID'] = $infos['ID'];
        $_SESSION['FONCTION'] = $infos['FONCTION'];
        $_SESSION['MDP'] = $infos['MDP'];
       echo "<p class='text-dark alert alert-primary alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-smiley h1'></i> l'Utilisateur  Connecte</p>  "; // 2
        header('refresh:2 ;Achiver/bureau_du_enregistrement.php');
    } else {
       echo "<p class='text-dark alert alert-danger alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-warning-circle h1'></i> Cet utilisateur n'est pas reconnu par notre Data!</p>  "; // 2
       header('refresh:2 ;immobiere.php');
    }
}
?>
<?php
if (isset($_POST['conn3'])) {
    $mdp = htmlentities(trim($_POST['mdp']));
    include "Achiver/BD/Data.php";
    $c = $db->prepare("SELECT * FROM user WHERE MDP=?");
    $c->execute(array($mdp));
    $i = $c->rowcount();
    if ($i == 1) {
        $infos = $c->fetch();
        $_SESSION['ID'] = $infos['ID'];
        $_SESSION['FONCTION'] = $infos['FONCTION'];
        $_SESSION['MDP'] = $infos['MDP'];
   echo "<p class='text-dark alert alert-primary alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-smiley h1'></i> l'Utilisateur  Connecte</p>  "; // 2
        header('refresh:2 ;Achiver/bureau_du_texation.php');
    } else {
  echo "<p class='text-dark alert alert-danger alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-warning-circle h1'></i> Cet utilisateur n'est pas reconnu par notre Data!</p>  "; // 2
   header('refresh:2 ;immobiere.php');
    }
}
?>
<?php
if (isset($_POST['conn4'])) {
    $mdp = htmlentities(trim($_POST['mdp']));
  include "Achiver/BD/Data.php";
    $c = $db->prepare("SELECT * FROM user WHERE MDP=?");
    $c->execute(array($mdp));
    $i = $c->rowcount();
    if ($i == 1) {
        $infos = $c->fetch();
        $_SESSION['ID'] = $infos['ID'];
        $_SESSION['FONCTION'] = $infos['FONCTION'];
        $_SESSION['MDP'] = $infos['MDP'];
      echo"<p class='text-dark alert alert-primary alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-smiley h1'></i> l'Utilisateur  Connecte</p>  "; // 2
        header('refresh:2 ;Achiver/bureau_du_contentieux.php');
    } else {
       echo"<p class='text-dark alert alert-danger alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-warning-circle h1'></i> Cet utilisateur n'est pas reconnu par notre Data!</p>  "; // 2
     header('refresh:2 ;immobiere.php');
    }
}
?>
<?php
if (isset($_POST['conn5'])) {
    $mdp = htmlentities(trim($_POST['mdp']));
   include "Achiver/BD/Data.php";
    $c = $db->prepare("SELECT * FROM user WHERE MDP=?");
    $c->execute(array($mdp));
    $i = $c->rowcount();
    if ($i == 1) {
        $infos = $c->fetch();
        $_SESSION['ID'] = $infos['ID'];
        $_SESSION['FONCTION'] = $infos['FONCTION'];
        $_SESSION['MDP'] = $infos['MDP'];
   echo "<p class='text-dark alert alert-primary alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-smiley h1'></i> l'Utilisateur  Connecte</p>  "; // 2
        header('refresh:2 ;Achiver/ime.php');
    } else {
      echo "<p class='text-dark alert alert-danger alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-warning-circle h1'></i> Cet utilisateur n'est pas reconnu par notre Data!</p>  "; // 2
      header('refresh:2 ;immobiere.php');
    }
}
?>

<?php
if (isset($_POST['conn6'])) {
    $mdp = htmlentities(trim($_POST['mdp']));
    include "Achiver/BD/Data.php";
    $c = $db->prepare("SELECT * FROM user WHERE MDP=?");
    $c->execute(array($mdp));
    $i = $c->rowcount();
    if ($i == 1) {
        $infos = $c->fetch();
        $_SESSION['ID'] = $infos['ID'];
        $_SESSION['FONCTION'] = $infos['FONCTION'];
        $_SESSION['MDP'] = $infos['MDP'];
        echo "<p class='text-dark alert alert-primary alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-smiley h1'></i> l'Utilisateur  Connecte</p>  "; // 2
        header('refresh:2 ;Achiver/bgenera.php');
    } else {
        echo "<p class='text-dark alert alert-danger alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-warning-circle h1'></i> Cet utilisateur n'est pas reconnu par notre Data!</p>  "; // 2
 header('refresh:2 ;cadastre.php');
    }
}
/* --- page premiere ----*/ 
?>

 


<?php
/* --- page suivant ----*/ 
if (isset($_POST['conn7'])) {
    $mdp = htmlentities(trim($_POST['mdp']));
 include "Achiver/BD/Data.php";
    $c = $db->prepare("SELECT * FROM user WHERE MDP=?");
    $c->execute(array($mdp));
    $i = $c->rowcount();
    if ($i == 1) {
        $infos = $c->fetch();
        $_SESSION['ID'] = $infos['ID'];
        $_SESSION['FONCTION'] = $infos['FONCTION'];
        $_SESSION['MDP'] = $infos['MDP'];
       echo "<p class='text-dark alert alert-primary alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-smiley h1'></i> l'Utilisateur  Connecte</p>  "; // 2
        header('refresh:2 ;Achiver/bureau_thenique.php');
    } else {
       echo "<p class='text-dark alert alert-danger alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-warning-circle h1'></i> Cet utilisateur n'est pas reconnu par notre Data!</p>  "; // 2
   header('refresh:2 ;cadastre.php');
    }
}
?>
<?php
if (isset($_POST['conn8'])) {
    $mdp = htmlentities(trim($_POST['mdp']));
   include "Achiver/BD/Data.php";
    $c = $db->prepare("SELECT * FROM user WHERE MDP=?");
    $c->execute(array($mdp));
    $i = $c->rowcount();
    if ($i == 1) {
        $infos = $c->fetch();
        $_SESSION['ID'] = $infos['ID'];
        $_SESSION['FONCTION'] = $infos['FONCTION'];
        $_SESSION['MDP'] = $infos['MDP'];
       echo "<p class='text-dark alert alert-primary alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-smiley h1'></i> l'Utilisateur  Connecte</p>  "; // 2
        header('refresh:2 ;Achiver/bureau_documentation.php');
    } else {
       echo "<p class='text-dark alert alert-danger alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-warning-circle h1'></i> Cet utilisateur n'est pas reconnu par notre Data!</p>  "; // 2
    header('refresh:2 ;cadastre.php');
    }
}
?>
<?php
if (isset($_POST['conn9'])) {
    $mdp = htmlentities(trim($_POST['mdp']));
    include "Achiver/BD/Data.php";
    $c = $db->prepare("SELECT * FROM user WHERE MDP=?");
    $c->execute(array($mdp));
    $i = $c->rowcount();
    if ($i == 1) {
        $infos = $c->fetch();
        $_SESSION['ID'] = $infos['ID'];
        $_SESSION['FONCTION'] = $infos['FONCTION'];
        $_SESSION['MDP'] = $infos['MDP'];
   echo "<p class='text-dark alert alert-primary alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-smiley h1'></i> l'Utilisateur  Connecte</p>  "; // 2
        header('refresh:2 ;Achiver/bureau_fiscal.php');
    } else {
  echo "<p class='text-dark alert alert-danger alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-warning-circle h1'></i> Cet utilisateur n'est pas reconnu par notre Data!</p>  "; // 2
 header('refresh:2 ;cadastre.php');
    }
}
?>
<?php
if (isset($_POST['conn10'])) {
    $mdp = htmlentities(trim($_POST['mdp']));
  include "Achiver/BD/Data.php";
    $c = $db->prepare("SELECT * FROM user WHERE MDP=?");
    $c->execute(array($mdp));
    $i = $c->rowcount();
    if ($i == 1) {
        $infos = $c->fetch();
        $_SESSION['ID'] = $infos['ID'];
        $_SESSION['FONCTION'] = $infos['FONCTION'];
        $_SESSION['MDP'] = $infos['MDP'];
      echo"<p class='text-dark alert alert-primary alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-smiley h1'></i> l'Utilisateur  Connecte</p>  "; // 2
        header('refresh:2 ;Achiver/bureau_police_fonciere.php');
    } else {
       echo"<p class='text-dark alert alert-danger alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-warning-circle h1'></i> Cet utilisateur n'est pas reconnu par notre Data!</p>  "; // 2
 header('refresh:2 ;cadastre.php');
    }
}
?>
<?php
if (isset($_POST['conn11'])) {
    $mdp = htmlentities(trim($_POST['mdp']));
   include "Achiver/BD/Data.php";
    $c = $db->prepare("SELECT * FROM user WHERE MDP=?");
    $c->execute(array($mdp));
    $i = $c->rowcount();
    if ($i == 1) {
        $infos = $c->fetch();
        $_SESSION['ID'] = $infos['ID'];
        $_SESSION['FONCTION'] = $infos['FONCTION'];
        $_SESSION['MDP'] = $infos['MDP'];
   echo "<p class='text-dark alert alert-primary alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-smiley h1'></i> l'Utilisateur  Connecte</p>  "; // 2
        header('refresh:2 ;Achiver/cad.php');
    } else {
      echo "<p class='text-dark alert alert-danger alert-dismissible mb-2 '>  <i class='icofont-duotone icofont-warning-circle h1'></i> Cet utilisateur n'est pas reconnu par notre Data!</p>  "; // 2
      header('refresh:2 ;cadastre.php');
    }
}
?>