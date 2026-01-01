<?php
    function addAssurance($libelle, $montant, $bonus){
        global $connexion;
        $sql = "INSERT INTO assurance (montant , libelle, bonus)
        values ( $montant,'$libelle', $bonus)";
        pg_query($connexion,$sql);
    }
?>

<?php
    function deleteAssurance($id){
        global $connexion;
        $sql = "DELETE FROM assurance where id = $id";
        pg_query($connexion,$sql);
    }
?>

<?php
    /*function updateAssurance($id ,$libelle, $montant, $bonus){
        global $connexion;
        $sql = "update assurance set montant =$montant, libelle = '$libelle' , bonus = $bonus where id = $id";
        pg_query($connexion,$sql);
    }*/


     function updateAssurance($id, $libelle, $montant, $bonus){
    global $connexion;

    $sql = "UPDATE assurance 
            SET libelle = $1, montant = $2, bonus = $3 
            WHERE id = $4";

    $result = pg_query_params($connexion, $sql, array($libelle, $montant, $bonus, $id));

    if(!$result){
        die("Erreur lors de la mise à jour : " . pg_last_error($connexion));
    }
}



?>

<?php
    function getAllAssurance(){
        global $connexion;
        $sql = "SELECT * FROM assurance";
        $result = pg_query($connexion,$sql);

        return pg_fetch_all($result);
    }
?>

<?php
    function getAssurance($id){
        global $connexion;
        $sql = "SELECT * FROM assurance  where id = $id";
        $result = pg_query($connexion,$sql);
         
        $data = pg_fetch_all($result);
        return $data ? $data[0] : null;
         
    }
?>