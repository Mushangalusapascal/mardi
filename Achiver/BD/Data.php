<?php

try {
  $db = new PDO('mysql:host=127.0.0.1; dbname=cadastre', 'root', '');
} catch (\PDOException $e) {
  die('Erreur: ' . $e->getMessage());
}
