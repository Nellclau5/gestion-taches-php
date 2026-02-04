
<?php
require_once "requets.php"; 
if (isset($_POST["ajoutUser"])){
   extract($_POST);
   if (addUser($prenom,$nom,$role,$login,$password)){
    header("location:http://localhost/PROJETTACHES2/?page=indexUser");
   }
   
}
?>