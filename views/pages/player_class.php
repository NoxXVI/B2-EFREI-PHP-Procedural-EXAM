<section id="item-dashboard">
    <hgroup>
        <h1>Gestion des classes</h1>
        <p>Liste des classes disponibles dans le jeu :</p>
    </hgroup>

    <!-- Formulaire d'ajout -->
    <div>
        <h3>Ajouter une nouvelle classe</h3>
        <form method="post">
            <table>
                <thead>
                <tr>
                    <th>Nom</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>
                        <input type="text" name="name" placeholder="Nom de la classe" required>
                    </td>
                    <td>
                        <button type="submit" name="action" value="add">Ajouter</button>
                    </td>
                </tr>
                </tbody>
            </table>
        </form>
    </div>

    <hr>

    <div id="items-list">
        <h3>Classes existantes</h3>
        <table>
            <colgroup>
                <col style="width: 50px;">   <!-- ID -->
                <col style="width: 800px;">  <!-- Nom -->
                <col style="width: 50px;">  <!-- Actions -->
            </colgroup>
            <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($p_classes as $class) : ?>
                <tr>
                    <form method="post">
                        <td>
                            <?= $class["id"] ?>
                            <input type="hidden" name="id" value="<?= $class["id"] ?>">
                        </td>
                        <td>
                            <input type="text" name="name" value="<?= $class["name"] ?>" required>
                        </td>
                        <td role="group">
                            <button type="submit" name="action" value="update">Sauvegarder</button>
                            <button type="submit" class="delete" name="action" value="delete">Supprimer</button>
                        </td>
                    </form>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
