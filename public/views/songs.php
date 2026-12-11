<main>
    <h1><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></h1>
    <form action="/songs" method="get">
        <label for="search">Szukaj utworu lub kompozytora</label>
        <input id="search" name="q" type="search" value="<?= htmlspecialchars($searchTerm, ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Filtruj</button>
    </form>
    <?php if ($songs === []): ?>
        <p>Nie znaleziono utworów spełniających kryteria.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($songs as $song): ?>
                <li>
                    <article>
                        <h2><a href="/song/<?= (int) $song->getId() ?>"><?= htmlspecialchars($song->getTitle(), ENT_QUOTES, 'UTF-8') ?></a></h2>
                        <p>Kompozytor: <?= htmlspecialchars($song->getComposer() ?? 'Nieznany', ENT_QUOTES, 'UTF-8') ?></p>
                    </article>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>
