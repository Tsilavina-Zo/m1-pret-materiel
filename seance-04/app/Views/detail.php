    <main class="my-5">
        <a href="<?= e(url('/equipements')) ?>" class="btn btn-outline-primary">
            <- Retour à la liste
        </a>

        <div class="container border border-2 m-5 p-4">
            <div class="row mb-3">
                <div class="col">
                    **Référence :**
                    <?= e($equipement['reference']) ?>
                </div>

                <div class="col">
                    **Désignation :**
                    <?= e($equipement['designation']) ?>
                </div>

                <div class="col">
                    **État :**
                    <?= e($equipement['etat']) ?>
                </div>
            </div>
            <div class="row">
                <div class="col-4">
                    Salle B12
                </div>
                <div class="col-6">
                    acheté en 2023
                </div>
            </div>

            <?php if ($equipement['etat'] === 'Disponible'): ?>
                <a
                    href="<?= e(url('/prets/nouveau')) ?>?equipement=<?= (int) $equipement['id'] ?>"
                    class="btn btn-primary"
                >
                    Emprunter
                </a>
            <?php endif; ?>
        </div>

        <h3>Historique des prêts</h3>

        <?php if (!empty($prets)): ?>

            <ul>
                <?php foreach ($prets as $pret): ?>
                    <li>
                        <?= e($pret['emprunteur']) ?> :
                        <?= e($pret['date_sortie']) ?>
                        -- <?= e($pret['date_retour_prevue']) ?>

                        <?php if (!empty($pret['date_retour_effective'])): ?>
                            (Retourné le <?= e($pret['date_retour_effective']) ?>)
                        <?php else: ?>
                            (Pas encore retourné)

                            <form
                                action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>"
                                method="POST"
                                class="d-inline"
                            >
                                <button type="submit" class="btn btn-success btn-sm">
                                    Confirmer le retour
                                </button>
                            </form>

                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>

        <?php else: ?>

            <p>Aucun historique de prêt pour cet équipement.</p>

        <?php endif; ?>