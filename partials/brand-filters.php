<nav class="brand-filters" aria-label="Filter products by brand">
    <?php foreach ($brands as $brandKey => $brandName):
        $filterQuery = array_filter(['page' => $page, 'brand' => $brandKey === 'all' ? null : $brandKey, 'q' => $searchTerm ?: null, 'collection' => $collection ?: null]);
    ?>
        <a href="?<?= e(http_build_query($filterQuery)) ?>#collection" data-filter-brand="<?= e($brandKey) ?>" class="<?= $brand === $brandKey ? 'active' : '' ?>" <?= $brand === $brandKey ? 'aria-current="true"' : '' ?>><?= e($brandName) ?></a>
    <?php endforeach; ?>
</nav>
