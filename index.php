<?php
session_start();

$brands = ['all' => 'All Brands', 'nafesa' => 'Nafesa', 'zeky' => 'Zeky', 'choco-albab' => 'Choco Albab'];

// Product photography belongs to the respective brands. Prices are prototype data.
$products = [
    'eleganza-noir' => ['name' => 'Eleganza · Noir', 'brand' => 'Nafesa', 'brand_key' => 'nafesa', 'category' => 'Hijabs', 'price' => 89, 'subtitle' => 'Quiet elegance, beautifully expressed.', 'description' => 'A refined addition to your everyday wardrobe. Discover the understated elegance of the Nafesa Eleganza collection.', 'benefits' => ['Eleganza collection', 'Noir colourway', 'An effortless wardrobe essential'], 'size' => 'Eleganza collection', 'badge' => 'Bestseller', 'image' => 'nafesa-noir.webp', 'tone' => 'sand'],
    'brain-hero' => ['name' => 'Zeky Brain Hero', 'brand' => 'Zeky', 'brand_key' => 'zeky', 'category' => 'Wellness', 'price' => 69, 'subtitle' => 'A little care for their everyday.', 'description' => 'Meet Brain Hero, the signature children’s nutrition product from Zeky. Explore the brand’s colourful approach to everyday wellness.', 'benefits' => ['Signature Brain Hero range', 'Made for the family routine', 'Follow the product label for use'], 'size' => 'Single bottle', 'badge' => 'Community favourite', 'image' => 'zeky-bottles.webp', 'tone' => 'mint'],
    'belgian-dark' => ['name' => 'Belgian Dark Chocolate', 'brand' => 'Choco Albab', 'brand_key' => 'choco-albab', 'category' => 'Treats', 'price' => 25, 'subtitle' => 'Your well-deserved chocolate moment.', 'description' => 'Chocolate-coated cereals with almond topping. A little indulgence to enjoy yourself or share with someone special.', 'benefits' => ['Belgian dark chocolate flavour', 'Crunchy chocolate-coated cereals', 'A treat for sharing'], 'size' => 'Signature Chocotub', 'badge' => 'Bestseller', 'image' => 'choco-dark.webp', 'tone' => 'cocoa'],
    'eleganza-perla' => ['name' => 'Eleganza · Perla', 'brand' => 'Nafesa', 'brand_key' => 'nafesa', 'category' => 'Hijabs', 'price' => 89, 'subtitle' => 'A softer shade of everyday luxury.', 'description' => 'Discover Perla from the Eleganza collection. A graceful finishing touch for thoughtful everyday dressing.', 'benefits' => ['Eleganza collection', 'Perla colourway', 'Easy to style, day to evening'], 'size' => 'Eleganza collection', 'badge' => 'New arrival', 'image' => 'nafesa-perla.webp', 'tone' => 'sand'],
    'choco-rice' => ['name' => 'Choco Rice Premium', 'brand' => 'Choco Albab', 'brand_key' => 'choco-albab', 'category' => 'Treats', 'price' => 22, 'subtitle' => 'Small bites. Happy moments.', 'description' => 'Rice-shaped cereals coated in milk chocolate and almond nibs. An easy favourite for your afternoon break.', 'benefits' => ['Milk chocolate coating', 'Crunchy rice-shaped cereals', 'Finished with almond nibs'], 'size' => 'Premium Chocotub', 'badge' => 'New arrival', 'image' => 'choco-rice.webp', 'tone' => 'cocoa'],
    'eleganza-onice' => ['name' => 'Eleganza · Onice', 'brand' => 'Nafesa', 'brand_key' => 'nafesa', 'category' => 'Hijabs', 'price' => 89, 'subtitle' => 'Considered style, from day to night.', 'description' => 'A timeless colourway in the Nafesa Eleganza collection. Thoughtful style for all the moments that make your day.', 'benefits' => ['Eleganza collection', 'Onice colourway', 'A versatile finishing touch'], 'size' => 'Eleganza collection', 'badge' => 'New arrival', 'image' => 'nafesa-onice.webp', 'tone' => 'sand'],
    'brain-hero-duo' => ['name' => 'Brain Hero Duo', 'brand' => 'Zeky', 'brand_key' => 'zeky', 'category' => 'Wellness', 'price' => 129, 'subtitle' => 'Twice the everyday care.', 'description' => 'A prototype two-bottle bundle of Zeky Brain Hero, bringing your family’s everyday essentials together.', 'benefits' => ['Two-bottle prototype bundle', 'Signature Brain Hero range', 'Follow the product label for use'], 'size' => '2-bottle bundle', 'badge' => '', 'image' => 'zeky-products.webp', 'tone' => 'mint'],
    'choco-ball' => ['name' => 'Choco Ball Premium', 'brand' => 'Choco Albab', 'brand_key' => 'choco-albab', 'category' => 'Treats', 'price' => 22, 'subtitle' => 'A little bite of joy.', 'description' => 'Crunchy chocolate cereal balls coated in milk chocolate with almonds. Made for a sweet little pause in your day.', 'benefits' => ['Crunchy cereal centres', 'Milk chocolate coating', 'Finished with almonds'], 'size' => 'Premium Chocotub', 'badge' => '', 'image' => 'choco-ball.webp', 'tone' => 'cocoa'],
];

function icon($name)
{
    $paths = [
        'search' => '<circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/>',
        'bag' => '<path d="M5 7h14l1 14H4L5 7Z"/><path d="M8 8V6a4 4 0 0 1 8 0v2"/>',
        'heart' => '<path d="M20.5 5.5a5 5 0 0 0-7 0L12 7l-1.5-1.5a5 5 0 0 0-7 7L12 21l8.5-8.5a5 5 0 0 0 0-7Z"/>',
        'spark' => '<path d="m12 3 2.5 6.5L21 12l-6.5 2.5L12 21l-2.5-6.5L3 12l6.5-2.5L12 3Z"/>'
    ];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function money($amount)
{
    return 'RM ' . number_format((float) $amount, 2);
}

function product_image($product, $width = 900)
{
    return 'assets/images/' . $product['image'];
}

function cart_count()
{
    return array_sum($_SESSION['cart'] ?? []);
}

function cart_total($products)
{
    $total = 0;
    foreach ($_SESSION['cart'] ?? [] as $id => $quantity) {
        if (isset($products[$id])) {
            $total += $products[$id]['price'] * $quantity;
        }
    }
    return $total;
}

function redirect_to($url)
{
    header('Location: ' . $url, true, 303);
    exit;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$page = $_GET['page'] ?? 'home';
$allowedPages = ['home', 'shop', 'product', 'cart', 'checkout', 'payment', 'confirmation'];
if (!in_array($page, $allowedPages, true)) {
    $page = 'home';
}

$notice = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_to_cart') {
        $id = $_POST['product_id'] ?? '';
        $quantity = max(1, min(10, (int) ($_POST['quantity'] ?? 1)));
        if (isset($products[$id])) {
            $_SESSION['cart'][$id] = min(99, ($_SESSION['cart'][$id] ?? 0) + $quantity);
            redirect_to('?page=cart&added=1');
        }
        $error = 'That product is not available right now.';
    } elseif ($action === 'update_cart') {
        foreach ($_POST['quantity'] ?? [] as $id => $quantity) {
            if (!isset($products[$id])) {
                continue;
            }
            $quantity = (int) $quantity;
            if ($quantity <= 0) {
                unset($_SESSION['cart'][$id]);
            } else {
                $_SESSION['cart'][$id] = min(99, $quantity);
            }
        }
        redirect_to('?page=cart&updated=1');
    } elseif ($action === 'remove_item') {
        $id = $_POST['product_id'] ?? '';
        unset($_SESSION['cart'][$id]);
        redirect_to('?page=cart&updated=1');
    } elseif ($action === 'place_order') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $postcode = trim($_POST['postcode'] ?? '');

        if (cart_count() < 1) {
            $error = 'Your bag is empty. Add something lovely before checking out.';
            $page = 'cart';
        } elseif ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $address === '' || $city === '' || $postcode === '') {
            $error = 'Please complete every field with a valid email address.';
            $page = 'checkout';
        } else {
            $_SESSION['pending_order'] = [
                'number' => 'CY' . strtoupper(substr(bin2hex(random_bytes(5)), 0, 8)),
                'name' => $name,
                'email' => $email,
                'address' => $address,
                'city' => $city,
                'postcode' => $postcode,
                'items' => $_SESSION['cart'],
                'total' => cart_total($products),
            ];
            redirect_to('?page=payment');
        }
    } elseif ($action === 'pay') {
        if (!empty($_SESSION['pending_order'])) {
            $_SESSION['completed_order'] = $_SESSION['pending_order'];
            unset($_SESSION['pending_order']);
            $_SESSION['cart'] = [];
            redirect_to('?page=confirmation');
        }
        redirect_to('?page=cart');
    }
}

if (isset($_GET['added'])) {
    $notice = 'Added to your bag. Good choice.';
} elseif (isset($_GET['updated'])) {
    $notice = 'Your bag has been updated.';
}

$category = $_GET['category'] ?? 'All';
$brand = $_GET['brand'] ?? 'all';
if (!isset($brands[$brand])) $brand = 'all';
$collection = ($_GET['collection'] ?? '') === 'new' ? 'new' : '';
$selectedProduct = $products[$_GET['id'] ?? ''] ?? null;
$searchTerm = trim($_GET['q'] ?? '');
// Keep all matching products in the HTML so brand filtering also works instantly.
$catalogueProducts = array_filter($products, function ($product) use ($category, $searchTerm, $collection) {
    $matchesCategory = $category === 'All' || $product['category'] === $category;
    $matchesSearch = $searchTerm === '' || stripos(implode(' ', [$product['name'], $product['subtitle'], $product['category'], $product['brand']]), $searchTerm) !== false;
    return $matchesCategory && $matchesSearch && ($collection !== 'new' || $product['badge'] === 'New arrival');
});
$filteredProducts = array_filter($catalogueProducts, fn($product) => $brand === 'all' || $product['brand_key'] === $brand);
$pageTitles = [
    'home' => 'Three Brands. One Destination.',
    'shop' => 'The everyday edit',
    'product' => $selectedProduct ? $selectedProduct['name'] : 'Product',
    'cart' => 'Your little bag',
    'checkout' => 'Almost yours',
    'payment' => 'One last little step',
    'confirmation' => 'A little something is on its way',
];
$title = $pageTitles[$page];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Discover Nafesa, Zeky and Choco Albab. Thoughtful style, everyday wellness and little indulgences, together at The Good Edit.">
    <title><?= e($title) ?> · The Good Edit</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;450;500;550;600;650;700&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="page-<?= e($page) ?>">
    <a class="skip-link" href="#main">Skip to content</a>
    <div class="announcement"><span>Thoughtfully chosen. Beautifully together.</span><span>Three homegrown brands. One happy place.</span></div>
    <header class="site-header">
        <a class="wordmark" href="index.php" aria-label="The Good Edit home">the good edit<span>A LITTLE OF EVERYTHING GOOD</span></a>
        <nav class="main-nav" aria-label="Main navigation">
            <a href="?page=shop" <?= $page === 'shop' && !$collection ? 'aria-current="page"' : '' ?>>Shop all</a>
            <a href="index.php#brands">Our brands</a>
            <a href="?page=shop&amp;collection=new" <?= $collection === 'new' ? 'aria-current="page"' : '' ?>>New arrivals</a>
            <a href="index.php#our-story">The good story</a>
        </nav>
        <div class="header-actions">
            <form class="search-form" action="index.php" method="get">
                <input type="hidden" name="page" value="shop">
                <label class="sr-only" for="header-search">Search products</label>
                <input id="header-search" name="q" type="search" placeholder="Find something good" value="<?= e($searchTerm) ?>">
                <button aria-label="Search products"><?= icon('search') ?></button>
            </form>
            <a class="bag-link" href="?page=cart" aria-label="Shopping bag, <?= cart_count() ?> items"><?= icon('bag') ?><span><?= cart_count() ?></span></a>
        </div>
    </header>

    <main id="main">
        <?php if ($notice !== ''): ?><div class="notice" role="status"><?= e($notice) ?></div><?php endif; ?>
        <?php if ($error !== ''): ?><div class="notice error" role="alert"><?= e($error) ?></div><?php endif; ?>

        <?php if ($page === 'home'): ?>
            <section class="hero section-wrap" aria-labelledby="hero-title">
                <div class="hero-copy">
                    <p class="eyebrow"><span class="tiny-star" aria-hidden="true">✳</span> GOOD THINGS, ALL IN ONE PLACE</p>
                    <h1 id="hero-title">Three Brands.<br><em>One Destination.</em></h1>
                    <p class="hero-intro">A little style. A little wellness. A little indulgence.<br>Discover everyday favourites, thoughtfully brought together.</p>
                    <div class="hero-buttons"><a class="button button-dark" href="?page=shop">Explore the collection</a><a class="text-link" href="#brands">Meet our brands</a></div>
                    <div class="hero-brands"><span>CURATED FOR YOUR EVERYDAY</span><div><img src="assets/images/nafesa-logo.webp" alt="Nafesa"><i></i><img src="assets/images/zeky-logo.webp" alt="Zeky"><i></i><img src="assets/images/choco-logo.webp" alt="Choco Albab"></div></div>
                </div>
                <div class="hero-art" aria-label="Style, wellness and indulgence from our three brands">
                    <div class="hero-photo"><img src="assets/images/nafesa-banner.webp" alt="Nafesa hijab styled with effortless elegance" fetchpriority="high"><span>EVERYDAY, BEAUTIFULLY.</span></div>
                    <div class="hero-mini hero-wellness"><span>FEEL A LITTLE GOOD</span><img src="assets/images/zeky-products.webp" alt="Zeky Brain Hero nutrition"><b>Wellness, with love.</b></div>
                    <div class="hero-mini hero-treat"><span>YOUR LITTLE INDULGENCE</span><img src="assets/images/choco-dark.webp" alt="Choco Albab Belgian Dark Chocolate"><b>Joy in every bite.</b></div>
                    <div class="hero-seal" aria-hidden="true">a little<br><em>good</em><br>every day</div>
                </div>
            </section>
            <div class="values-strip section-wrap"><span><?= icon('spark') ?> Three brands, thoughtfully curated</span><span><?= icon('bag') ?> One bag. One easy checkout.</span><span><?= icon('heart') ?> Homegrown, heart-led favourites</span></div>

            <section class="brand-section section-wrap" id="brands" aria-labelledby="brands-title">
                <div class="section-heading"><div><p class="eyebrow">DIFFERENT WORLDS. SHARED GOODNESS.</p><h2 id="brands-title">Find your kind of good.</h2></div><p>Three unique brands.<br>A little something for every part of you.</p></div>
                <div class="brand-grid">
                    <a class="brand-card brand-nafesa" href="?page=shop&amp;brand=nafesa#collection" aria-label="Shop Nafesa">
                        <img class="brand-background" src="assets/images/nafesa-banner.webp" alt="Nafesa modest fashion collection" loading="lazy">
                        <div class="brand-card-top"><img class="brand-logo" src="assets/images/nafesa-logo.webp" alt="Nafesa"><span>MODEST LUXURY</span></div>
                        <div class="brand-card-copy"><p>Elegance in<br>every moment.</p><span class="brand-description">Thoughtfully made. Effortlessly you.</span><span class="button button-white">Shop Now</span></div>
                    </a>
                    <a class="brand-card brand-zeky" href="?page=shop&amp;brand=zeky#collection" aria-label="Shop Zeky">
                        <div class="brand-card-top"><img class="brand-logo" src="assets/images/zeky-logo.webp" alt="Zeky"><span>EVERYDAY WELLNESS</span></div>
                        <div class="brand-card-copy"><p>Small rituals.<br>Brighter days.</p><span class="brand-description">A little care goes a long way.</span><span class="button button-white">Shop Now</span></div>
                        <img class="brand-product" src="assets/images/zeky-bottles.webp" alt="Zeky Brain Hero bottles" loading="lazy">
                    </a>
                    <a class="brand-card brand-choco" href="?page=shop&amp;brand=choco-albab#collection" aria-label="Shop Choco Albab">
                        <div class="brand-card-top"><img class="brand-logo" src="assets/images/choco-logo.webp" alt="Choco Albab"><span>LITTLE INDULGENCES</span></div>
                        <div class="brand-card-copy"><p>Happiness,<br>by the spoonful.</p><span class="brand-description">Because you deserve a sweet moment.</span><span class="button button-white">Shop Now</span></div>
                        <img class="brand-product" src="assets/images/choco-dark.webp" alt="Choco Albab chocolate tub" loading="lazy">
                    </a>
                </div>
            </section>
        <?php endif; ?>

        <?php if ($page === 'home' || $page === 'shop'): ?>
            <section class="product-section section-wrap" id="collection" data-catalogue data-selected-brand="<?= e($brand) ?>" aria-labelledby="collection-title">
                <div class="section-heading"><div><p class="eyebrow"><?= $collection === 'new' ? 'FRESH FINDS, JUST FOR YOU' : 'THE EVERYDAY EDIT' ?></p><h<?= $page === 'shop' ? '1' : '2' ?> id="collection-title"><?= $searchTerm !== '' ? 'Good finds for “' . e($searchTerm) . '”' : ($collection === 'new' ? 'New to the good life.' : 'Good things. Great finds.') ?></h<?= $page === 'shop' ? '1' : '2' ?>></div><a class="text-link" href="?page=shop<?= $collection ? '' : '&amp;collection=new' ?>"><?= $collection ? 'Shop all products' : 'Discover new arrivals' ?></a></div>
                <div class="catalogue-toolbar"><?php include __DIR__ . '/partials/brand-filters.php'; ?><span class="result-count" data-result-count role="status" aria-live="polite"><?= count($filteredProducts) ?> finds to fall in love with</span></div>
                <div class="product-grid">
                    <?php foreach ($catalogueProducts as $id => $product): ?>
                        <?php include __DIR__ . '/partials/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>
                <div class="empty-state" data-empty-state <?= $filteredProducts ? 'hidden' : '' ?>><h3>No finds just yet.</h3><p>Try another brand or search for something different.</p><a class="text-link" href="?page=shop">Explore all products</a></div>
                <p class="catalogue-note">A curated preview of good things to come. Prices and bundles are for demonstration.</p>
            </section>
            <?php if ($page === 'home'): ?>
                <section class="editorial-banner section-wrap" id="our-story"><div><p class="eyebrow">THE GOOD LIFE IS IN THE LITTLE THINGS</p><h2>Your everyday,<br><em>a little more special.</em></h2><p>What you wear. How you care. The treats you share.<br>We bring together the brands that make it all feel good.</p><a class="button button-dark" href="?page=shop&amp;collection=new">Find your next favourite</a></div><div class="editorial-image"><img src="assets/images/nafesa-banner.webp" alt="Nafesa Secret Garden lifestyle collection" loading="lazy"></div></section>
                <section class="closing-note section-wrap"><span aria-hidden="true">✳</span><p>Individually unique. <em>Beautifully together.</em></p><span>NAFESA &nbsp; / &nbsp; ZEKY &nbsp; / &nbsp; CHOCO ALBAB</span></section>
            <?php endif; ?>

        <?php elseif ($page === 'product' && $selectedProduct): ?>
            <section class="product-detail section-wrap">
                <div class="detail-image <?= e($selectedProduct['tone']) ?>">
                    <img src="<?= e(product_image($selectedProduct, 1200)) ?>" alt="<?= e($selectedProduct['name']) ?>">
                </div>
                <div class="detail-copy">
                    <p class="eyebrow"><?= e(strtoupper($selectedProduct['brand'])) ?> · <?= e($selectedProduct['size']) ?></p>
                    <h1><?= e($selectedProduct['name']) ?>.</h1>
                    <p class="detail-subtitle"><?= e($selectedProduct['subtitle']) ?></p>
                    <p class="detail-price"><?= money($selectedProduct['price']) ?></p>
                    <p class="detail-description"><?= e($selectedProduct['description']) ?></p>
                    <form method="post" class="add-form">
                        <input type="hidden" name="action" value="add_to_cart">
                        <input type="hidden" name="product_id" value="<?= e($_GET['id'] ?? '') ?>">
                        <label for="quantity">Quantity</label>
                        <input id="quantity" name="quantity" type="number" min="1" max="10" value="1">
                        <button class="button button-dark" type="submit">Add to your bag </button>
                    </form>
                    <div class="benefits"><h3>The little details</h3><ul><?php foreach ($selectedProduct['benefits'] as $benefit): ?><li><?= e($benefit) ?></li><?php endforeach; ?></ul></div>
                    <a class="text-link" href="?page=shop&amp;brand=<?= rawurlencode($selectedProduct['brand_key']) ?>">Back to <?= e($selectedProduct['brand']) ?></a>
                </div>
            </section>

        <?php elseif ($page === 'cart'): ?>
            <section class="section-wrap flow-page">
                <p class="eyebrow">YOUR GOOD FINDS</p>
                <h1>Your shopping <em>bag.</em></h1>
                <?php if (cart_count() === 0): ?>
                    <div class="empty-cart"><p>Your bag is taking a little breather.</p><a class="button button-dark" href="?page=shop">Explore the collection</a></div>
                <?php else: ?>
                    <div class="cart-layout">
                        <form method="post" class="cart-items">
                            <input type="hidden" name="action" value="update_cart">
                            <?php foreach ($_SESSION['cart'] as $id => $quantity): if (!isset($products[$id])) continue; $product = $products[$id]; ?>
                                <article class="cart-item">
                                    <a class="cart-thumb <?= e($product['tone']) ?>" href="?page=product&id=<?= e($id) ?>"><img src="<?= e(product_image($product, 300)) ?>" alt=""></a>
                                    <div class="cart-info"><a href="?page=product&id=<?= e($id) ?>"><?= e($product['name']) ?></a><span><?= e($product['brand'] . ' · ' . $product['size']) ?></span><strong><?= money($product['price']) ?></strong></div>
                                    <label class="sr-only" for="qty-<?= e($id) ?>">Quantity for <?= e($product['name']) ?></label>
                                    <input id="qty-<?= e($id) ?>" class="quantity-input" name="quantity[<?= e($id) ?>]" type="number" min="0" max="99" value="<?= (int) $quantity ?>">
                                    <strong class="line-total"><?= money($product['price'] * $quantity) ?></strong>
                                    <button class="remove-button" type="submit" form="remove-<?= e($id) ?>">Remove</button>
                                </article>
                            <?php endforeach; ?>
                            <button class="text-link update-button" type="submit">Update bag</button>
                        </form>
                        <aside class="summary-card">
                            <h2>Order summary</h2><div><span>Subtotal</span><strong><?= money(cart_total($products)) ?></strong></div>
                            <div><span>Shipping</span><span>Calculated at checkout</span></div>
                            <p>All three brands. One convenient checkout.</p>
                            <a class="button button-dark full-button" href="?page=checkout">Continue to checkout </a>
                            <a class="text-link" href="?page=shop">Keep on browsing</a>
                        </aside>
                    </div>
                    <?php foreach ($_SESSION['cart'] as $id => $quantity): ?>
                        <form id="remove-<?= e($id) ?>" method="post" class="hidden-form"><input type="hidden" name="action" value="remove_item"><input type="hidden" name="product_id" value="<?= e($id) ?>"></form>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>

        <?php elseif ($page === 'checkout'): ?>
            <section class="section-wrap flow-page">
                <p class="eyebrow">YOU'RE SO CLOSE</p><h1>Almost <em>yours.</em></h1>
                <?php if (cart_count() === 0): ?>
                    <div class="empty-cart"><p>Your bag is empty just now.</p><a class="button button-dark" href="?page=shop">Explore the collection</a></div>
                <?php else: ?>
                    <div class="checkout-layout">
                        <form method="post" class="checkout-form">
                            <input type="hidden" name="action" value="place_order">
                            <h2>Where should we send your good finds?</h2>
                            <label for="name">Full name</label><input id="name" name="name" autocomplete="name" required value="<?= e($_POST['name'] ?? '') ?>">
                            <label for="email">Email address</label><input id="email" name="email" type="email" autocomplete="email" required value="<?= e($_POST['email'] ?? '') ?>">
                            <label for="address">Street address</label><input id="address" name="address" autocomplete="street-address" required value="<?= e($_POST['address'] ?? '') ?>">
                            <div class="form-row"><div><label for="city">City</label><input id="city" name="city" autocomplete="address-level2" required value="<?= e($_POST['city'] ?? '') ?>"></div><div><label for="postcode">Postcode</label><input id="postcode" name="postcode" autocomplete="postal-code" required value="<?= e($_POST['postcode'] ?? '') ?>"></div></div>
                            <button class="button button-dark full-button" type="submit">Continue to payment </button>
                        </form>
                        <aside class="summary-card">
                            <h2>Your good finds</h2>
                            <?php foreach ($_SESSION['cart'] as $id => $quantity): if (!isset($products[$id])) continue; ?>
                                <div><span><?= e($products[$id]['name']) ?> × <?= (int) $quantity ?></span><strong><?= money($products[$id]['price'] * $quantity) ?></strong></div>
                            <?php endforeach; ?>
                            <div class="summary-total"><span>Total</span><strong><?= money(cart_total($products)) ?></strong></div>
                            <p>Demo checkout only — no real payment or delivery will be made.</p>
                        </aside>
                    </div>
                <?php endif; ?>
            </section>

        <?php elseif ($page === 'payment'): ?>
            <section class="section-wrap flow-page narrow-flow">
                <?php if (empty($_SESSION['pending_order'])): ?>
                    <p class="eyebrow">ONE LAST LITTLE STEP</p><h1>Your good finds <em>await.</em></h1>
                    <p>Your checkout details are not here yet. Head back to your bag to get started.</p><a class="button button-dark" href="?page=cart">Back to your bag</a>
                <?php else: $order = $_SESSION['pending_order']; ?>
                    <p class="eyebrow">DEMO PAYMENT</p><h1>One last little <em>step.</em></h1>
                    <div class="payment-card">
                        <div class="payment-recipient"><span>Delivering to</span><strong><?= e($order['name']) ?></strong><span><?= e($order['address']) ?>, <?= e($order['city']) ?> <?= e($order['postcode']) ?></span></div>
                        <h2>Choose a pretend payment method</h2>
                        <form method="post">
                            <input type="hidden" name="action" value="pay">
                            <label class="payment-option"><input type="radio" name="method" value="card" checked><span>Credit or debit card</span><b>VISA ····</b></label>
                            <label class="payment-option"><input type="radio" name="method" value="wallet"><span>Digital wallet</span><b>WALLET</b></label>
                            <div class="payment-total"><span>Demo total</span><strong><?= money($order['total']) ?></strong></div>
                            <p class="demo-note">This is a prototype. Clicking below simulates a successful payment; no payment details are collected.</p>
                            <button class="button button-dark full-button" type="submit">Place demo order · <?= money($order['total']) ?> </button>
                        </form>
                    </div>
                <?php endif; ?>
            </section>

        <?php elseif ($page === 'confirmation'): ?>
            <section class="section-wrap confirmation">
                <?php if (empty($_SESSION['completed_order'])): ?>
                    <p class="eyebrow">YOUR NEXT CHAPTER</p><h1>More good things <em>await.</em></h1><a class="button button-dark" href="?page=shop">Browse the shop</a>
                <?php else: $order = $_SESSION['completed_order']; ?>
                    <div class="confirmation-mark">♡</div><p class="eyebrow">ORDER <?= e($order['number']) ?></p>
                    <h1>Thank you,<br><em><?= e(explode(' ', $order['name'])[0]) ?>.</em></h1>
                    <p class="confirmation-copy">Your good finds are all together. In the real shop, an order update would be on its way to <strong><?= e($order['email']) ?></strong>.</p>
                    <div class="confirmation-summary"><span>Order total</span><strong><?= money($order['total']) ?></strong></div>
                    <a class="button button-dark" href="?page=shop">Back to the good stuff</a>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>

    <footer class="site-footer">
        <div class="footer-top section-wrap"><div class="footer-brand"><a class="wordmark" href="index.php">the good edit<span>A LITTLE OF EVERYTHING GOOD</span></a><p>Three brands. One destination.<br>Thoughtfully brought together for your everyday.</p></div><div class="footer-links"><div><strong>EXPLORE</strong><a href="?page=shop">Shop all products</a><a href="?page=shop&amp;collection=new">New arrivals</a><a href="index.php#our-story">Our story</a></div><div><strong>OUR BRANDS</strong><a href="?page=shop&amp;brand=nafesa">Nafesa</a><a href="?page=shop&amp;brand=zeky">Zeky</a><a href="?page=shop&amp;brand=choco-albab">Choco Albab</a></div><div><strong>YOUR GOOD FINDS</strong><a href="?page=cart">Shopping bag</a><a href="?page=checkout">Checkout</a><span>Made for the everyday.</span></div></div></div>
        <div class="footer-bottom section-wrap"><span>© <?= date('Y') ?> The Good Edit. All rights reserved.</span><span>Homegrown brands. Everyday goodness.</span><span>MY / EN &nbsp; · &nbsp; MYR RM</span></div>
    </footer>
    <script src="assets/app.js" defer></script>
</body>
</html>

