<?php
    function listAssurance(){
        $assurances = getAllAssurance();//model
        //var_dump($assurances);
        require './view/assurance/list.php';//view
         
    }

    function addFormAssurance(){
        require_once './view/assurance/add.php'; //view
    } 

    function saveFormAssurance( $libelle , $montant , $bonus ){
        addAssurance($libelle, $montant, $bonus);//model
        header('location:index.php');

    }

    function deleteOneAssurance($id){
        deleteAssurance($id);//model
        header('location:index.php');
    }

    function editAssurance($id){
        $assurances = getAssurance($id);//model
        //var_dump($assurances);
         require_once './view/assurance/edit.php'; //view
    }

    function updateOneAssurance($id , $libelle , $montant , $bonus){
         updateAssurance($id , $libelle , $montant , $bonus); //model
         header('location:index.php');
    }
?>