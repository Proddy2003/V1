 <?php
require_once './view/header.php';
require_once './model/database.php';
require_once './model/assuranceModel.php';
require_once './controller/assuranceController.php';

if(isset($_GET['action']) && !empty($_GET['action'])){
    if($_GET['action']=="addAssurance"){
        addFormAssurance(); //controller

    } elseif($_GET['action']=="saveAssurance"){
        $libelle = $_POST['libelle'];
        $montant= $_POST['montant'];
        $bonus = $_POST['bonus'];
        saveFormAssurance($libelle,$montant,$bonus); //controller

         if($_GET['action']=="updateAssurance"){
             extract($_POST);
             updateOneAssurance($id , $libelle , $montant , $bonus);
            
         }

    } elseif($_GET['action']=="deleteAssurance" && isset($_GET['id']) && !empty($_GET['id'])){
        $id = $_GET['id'];
        deleteOneAssurance($id); //controller

    }

    if($_GET['action']=="editAssurance"){
         $id = $_GET['id'];
         editAssurance($id); //controller
    }
    
    else {
        listAssurance(); //controller
    }

} else {
    listAssurance(); // affichage par défaut
}
?>
