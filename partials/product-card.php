<article class="product-card" data-product-brand="<?= e($product['brand_key']) ?>" <?= isset($brand) && $brand !== 'all' && $brand !== $product['brand_key'] ? 'hidden' : '' ?>>
    <a class="product-image <?= e($product['tone']) ?> <?= $product['brand_key'] === 'nafesa' ? 'photo-product' : '' ?>" href="?page=product&amp;id=<?= e($id) ?>">
        <img src="<?= e(product_image($product, 700)) ?>" alt="<?= e($product['brand'] . ' ' . $product['name']) ?>" loading="lazy" width="600" height="700">
        <?php if ($product['badge'] !== ''): ?><span class="product-badge <?= $product['badge'] === 'New arrival' ? 'badge-new' : '' ?>"><?= e($product['badge']) ?></span><?php endif; ?>
        <span class="product-view">Discover product</span>
    </a>
    <div class="product-card-info">
        <p class="product-brand"><?= e($product['brand']) ?></p>
        <h3><a href="?page=product&amp;id=<?= e($id) ?>"><?= e($product['name']) ?></a></h3>
        <p class="product-size"><?= e($product['size']) ?></p>
        <div class="product-bottom"><strong><?= money($product['price']) ?></strong>
            <form method="post" class="quick-add">
                <input type="hidden" name="action" value="add_to_cart">
                <input type="hidden" name="product_id" value="<?= e($id) ?>">
                <button type="submit" aria-label="Add <?= e($product['name']) ?> to cart">Add to cart <span aria-hidden="true">+</span></button>
            </form>
        </div>
    </div>
</article>
