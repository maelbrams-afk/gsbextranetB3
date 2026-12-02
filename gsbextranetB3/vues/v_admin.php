<div class="container">
    <h2>Administration du site</h2>

    <?php if (!empty($erreur)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php if ($message !== ''): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <h3>Maintenance</h3>
    <p>État actuel : <strong><?= $maintenance ? 'Activée' : 'Désactivée' ?></strong></p>
    <form method="post" action="index.php?uc=admin&action=maintenance">
        <input type="hidden" name="jetonCsrf" value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="maintenance" value="<?= $maintenance ? '0' : '1' ?>">
        <button class="btn <?= $maintenance ? 'btn-success' : 'btn-warning' ?>" type="submit">
            <?= $maintenance ? 'Remettre le site en service' : 'Mettre le site en maintenance' ?>
        </button>
    </form>

    <h3>Statistiques des produits</h3>
    <form method="get" action="index.php" class="form-inline">
        <input type="hidden" name="uc" value="admin">
        <div class="form-group">
            <label for="dateDebutStatistiques">Du</label>
            <input class="form-control" type="date" id="dateDebutStatistiques" name="dateDebut" value="<?= htmlspecialchars($dateDebut, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="form-group">
            <label for="dateFinStatistiques">Au</label>
            <input class="form-control" type="date" id="dateFinStatistiques" name="dateFin" value="<?= htmlspecialchars($dateFin, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <button class="btn btn-primary" type="submit">Filtrer les statistiques</button>
    </form>
    <?php if ($statistiques !== null): ?>
    <p>Nombre total de consultations : <strong><?= (int)$statistiques['totaux']['nombreConsultations'] ?></strong></p>
    <p>Nombre de médecins ayant consulté un produit : <strong><?= (int)$statistiques['totaux']['nombreMedecins'] ?></strong></p>
    <?php if (count($statistiques['produits']) > 0): ?>
        <table class="table table-striped">
            <thead><tr><th>Produit</th><th>Consultations</th></tr></thead>
            <tbody>
            <?php foreach ($statistiques['produits'] as $ligne): ?>
                <tr>
                    <td><?= htmlspecialchars($ligne['nomProduit'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= (int)$ligne['nombreConsultations'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <h4>Évolution quotidienne des consultations</h4>
    <?php if (count($statistiques['evolution']) === 0): ?>
        <p>Aucune consultation sur cette période.</p>
    <?php else: ?>
        <table class="table table-striped">
            <thead><tr><th>Jour</th><th>Consultations</th></tr></thead>
            <tbody>
            <?php foreach ($statistiques['evolution'] as $jour): ?>
                <tr>
                    <td><?= htmlspecialchars($jour['jour'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= (int)$jour['nombreConsultations'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <?php endif; ?>

    <h3>Historique des opérations sur les produits</h3>
    <form method="get" action="index.php" class="form-inline">
        <input type="hidden" name="uc" value="admin">
        <div class="form-group">
            <label for="compteJournal">Compte</label>
            <input class="form-control" type="text" id="compteJournal" name="compte" maxlength="50" value="<?= htmlspecialchars($compteFiltre, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="form-group">
            <label for="operationJournal">Opération</label>
            <select class="form-control" id="operationJournal" name="operation">
                <option value="">Toutes</option>
                <?php foreach (array('creation', 'modification', 'suppression') as $typeOperation): ?>
                    <option value="<?= $typeOperation ?>" <?= $actionFiltre === $typeOperation ? 'selected' : '' ?>><?= htmlspecialchars($typeOperation, ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="dateDebutJournal">Du</label>
            <input class="form-control" type="date" id="dateDebutJournal" name="dateDebut" value="<?= htmlspecialchars($dateDebut, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="form-group">
            <label for="dateFinJournal">Au</label>
            <input class="form-control" type="date" id="dateFinJournal" name="dateFin" value="<?= htmlspecialchars($dateFin, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <button class="btn btn-primary" type="submit">Filtrer le journal</button>
    </form>
    <?php if (count($operations) === 0): ?>
        <p>Aucune opération n'a encore été enregistrée.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead><tr><th>Date</th><th>Compte</th><th>Opération</th><th>Produit</th><th>Adresse IP</th></tr></thead>
                <tbody>
                <?php foreach ($operations as $operation): ?>
                    <tr>
                        <td><?= htmlspecialchars($operation['dateOperation'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($operation['compte'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($operation['action'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($operation['nomProduit'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($operation['adresseIp'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
