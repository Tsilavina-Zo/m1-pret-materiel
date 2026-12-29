    <form method="GET" action="<?= e(url('/equipements')) ?>" class="mb-4">
        <div class="input-group">
            <input
                type="text"
                name="q"
                class="form-control"
                placeholder="Rechercher un équipement..."
                value="<?= e($q) ?>"
            >
            <button type="submit" class="btn btn-primary">
                Rechercher
            </button>
        </div>
    </form>
    <h2>Équipements</h2>
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Référence</th>
                <th>Désignation</th>
                <th>État</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>

            <?php if (empty($equipements)) : ?>

                <tr>
                    <td colspan="4" class="text-center">
                        Aucun équipement
                    </td>
                 </tr>

            <?php  else : ?>

                <?php foreach ($equipements as $eq) : ?>

                    <tr>
                        <td><?= e($eq['reference']) ?></td>
                        <td><?= e($eq['designation']) ?></td>
                        <td>
                            <span class="badge rounded-pill <?= e(classe_etat($eq['etat'])) ?>">
                                <?= e($eq['etat']) ?>
                            </span>
                        </td>
                        <td>
                            <a class="btn btn-outline-primary btn-sm"
                            href="<?= e(url('/equipements/' . (int) $eq['id'])) ?>">
                                Voir
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

        </tbody>
    </table>