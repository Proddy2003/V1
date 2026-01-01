
 <div class="container">
    <a href="?action=addAssurance" class="btn btn-success">Add</a>
    <br>
    <table class="table table-striped mt-5">
        <tr>
            <th>Id</th>
            <th>Libelle</th>
            <th>Montant</th>
            <th>Bonus</th>
            <th>Action(s)</th>
        </tr>
        <?php foreach($assurances as $a) { ?>
        <tr>
            <td><?= $a['id'] ?></td>
            <td><?= $a['libelle'] ?></td>
            <td><?= $a['montant'] ?></td>
            <td><?= $a['bonus'] ?></td>

            <td>
                 <a href="?action=deleteAssurance&id=<?= $a['id'] ?>" class="btn btn-danger">Supprimer</a>
                 <a href="?action=editAssurance&id=<?= $a['id'] ?>" class="btn btn-primary">Modifier</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>