<div class="container">
    <form action="?action=updateAssurance" method="POST">
        <input type="hidden" name="id" value="<?=$assurances['id']?>">
        <label for="">Libelle</label>
        <input type="text" name="libelle" class="form-control" value ="<?=$assurances ['libelle']?>">
        <label for="">Montant</label>
        <input type="text" name="montant" class="form-control" value ="<?=$assurances ['montant']?>">
        <label for="">Bonus</label>
        <input type="text" name="bonus" class="form-control" value ="<?=$assurances ['bonus']?>">

        <br>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
 </div>