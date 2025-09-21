<section id="item-dashboard">
    <hgroup>
        <h1>Gestion des classes</h1>
        <p>Liste des classes disponibles dans le jeu :</p>
    </hgroup>

    <!-- Formulaire d'ajout -->
    <div>
        <h3>Ajouter un nouveau joueur</h3>
        <form method="post">
            <table>
                <thead>
                <tr>
                    <th>Nom</th>
                    <th>Classe</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>
                        <input type="text" name="name" placeholder="Nom du joueur" required>
                    </td>
                    <td>
                        <select name="player_class">
                            <?php foreach ($p_classes as $p_class) : ?>
                                <option value="<?= $p_class["id"] ?>">
                                    <?= htmlspecialchars($p_class["name"]) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td>
                        <button type="submit" name="action" value="add">Ajouter</button>
                    </td>
                </tr>
                </tbody>
            </table>
        </form>
    </div>

    <div>
        <h3>Joueurs existants</h3>
        <form method="get">
            <input type="search" id="search_input" name="search" placeholder="Rechercher un joueur...">
            <fieldset role="group" class="container filter" >
                <legend><p>
                        Filtrer par classe
                    </p>
                </legend>
                <!-- Il ne voulait pas rester sur la page player :( -->
                <input type="hidden" name="page" value="players">
                <input type="checkbox" id="filter_toggle">
                <select name="class_id" id="filter_select">
                    <?php foreach ($p_classes as $p_class) : ?>
                        <option value="<?= $p_class["id"] ?>">
                            <?= htmlspecialchars($p_class["name"]) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </fieldset>
        </form>
        <script>
            const toggle = document.getElementById('filter_toggle');
            const search = document.getElementById('search_input');
            const select = document.getElementById('filter_select');

            function updateFilters() {
                // Si la case est cochée, on active les filtres, sinon on les désactive
                const enabled = toggle.checked;
                select.disabled = !enabled;
            }

            // Au chargement
            updateFilters();

            // Quand la case change
            toggle.addEventListener('change', updateFilters);
        </script>
        <table>
            <colgroup>
                <col style="width: 50px;">   <!-- ID -->
                <col style="width: 150px;">  <!-- Nom -->
                <col style="width: 80px;">   <!-- XP -->
                <col style="width: 80px;">   <!-- PV -->
                <col style="width: 80px;">   <!-- ATK -->
                <col style="width: 120px;">  <!-- Classe -->
                <col style="width: 50px;">  <!-- Actions -->
            </colgroup>
            <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>XP</th>
                <th>PV</th>
                <th>ATK</th>
                <th>Classe</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($players as $player) : ?>
                <tr>
                    <form method="post">
                        <td><?= $player["id"] ?>
                            <input type="hidden" name="id" value="<?= $player["id"] ?>">
                        </td>
                        <td><input type="text" name="name" value="<?= $player["username"] ?>" required></td>
                        <td><input type="number" name="XP" value="<?= $player["XP"] ?>" required></td>
                        <td><input type="number" name="PV" value="<?= $player["PV"] ?>" required></td>
                        <td><input type="number" name="ATK" value="<?= $player["ATK"] ?>" required></td>
                        <td>
                            <select name="player_class">
                                <?php foreach ($p_classes as $p_class) : ?>
                                    <option value="<?= $p_class["id"] ?>"
                                            <?= $p_class["id"] == $player["class_id"] ? "selected" : "" ?>>
                                        <?= htmlspecialchars($p_class["name"]) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td role="group">
                            <button type="submit" name="action" value="update">Save</button>
                            <button type="submit" class="delete" name="action" value="delete">Del</button>
                        </td>
                    </form>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
