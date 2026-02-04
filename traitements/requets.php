<?php 
include_once "db.php";
function getUsers (){
    $requets="select * FROM utilisateurs";
    global $pdo;
    $exe= $pdo->query($requets);
    return $exe->fetchAll();
}
function addUser ($prenom,$nom,$role,$login,$motdepasse){
    global $pdo;
    $st=$pdo->prepare("insert INTO utilisateurs (prenom,nom,role,login,password) values(?,?,?,?,?)");
    return $st->execute([$prenom,$nom,$role,$login,$motdepasse]);

}

?>