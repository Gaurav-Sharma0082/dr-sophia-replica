<?php require_once __DIR__ . '/data.php'; ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Personalized naturopathic healthcare for women's health, fertility, pregnancy, hormones, skin and digestion.">
    <title><?php echo htmlspecialchars($clinicName); ?> | Naturopathic Doctor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@400;500;600&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Libre+Bodoni:ital,wght@0,400..700;1,400..700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body>
    <div class="topbar">
        <div class="container topbar-inner">
            <div class="top-actions"><a href="<?php echo $bookingUrl; ?>">Accepting New Patients</a><a
                    href="<?php echo $bookingUrl; ?>">Returning Patients Or Follow Up – Click Here</a></div>
            <div class="top-social"><a aria-label="Email" href="mailto:#"><i
                        class="bi bi-envelope-fill"></i></a><a aria-label="Phone"
                    href="tel:#"><i class="bi bi-telephone-fill"></i></a><a
                    aria-label="Instagram" href="#"><i
                        class="bi bi-instagram"></i></a><a aria-label="LinkedIn" href="#"><i
                        class="bi bi-linkedin"></i></a></div>
        </div>
    </div>
    <header class="site-header">
        <div class="container header-inner">
            <button class="hamburger" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu"
                aria-label="Open menu"><i class="bi bi-list"></i></button>
            <a class="brand" href="index.php"><?php echo htmlspecialchars($clinicName); ?></a>
            <nav class="desktop-nav">
                <ul>
                    <?php foreach($navItems as $item): ?>
                    <li class="nav-item-custom <?php echo !empty($item['children'])?'has-dropdown':''; ?>">
                        <?php if(!empty($item['children'])): ?><a
                            href="#<?php echo strtolower(str_replace(' ','-', $item['label'])); ?>"
                            class="nav-link-custom"><?php echo htmlspecialchars($item['label']); ?> <i
                                class="bi bi-chevron-down"></i></a>
                        <div class="dropdown-menu-custom"><?php foreach($item['children'] as $child): ?><a
                                href="<?php echo $child['href']; ?>"><?php echo htmlspecialchars($child['label']); ?></a><?php endforeach; ?>
                        </div>
                        <?php else: ?><a class="nav-link-custom"
                            href="<?php echo $item['href']; ?>"><?php echo htmlspecialchars($item['label']); ?></a><?php endif; ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <a class="btn-pink header-book" href="<?php echo $bookingUrl; ?>">Book A Free Discovery Call</a>
        </div>
    </header>
    <div class="offcanvas offcanvas-start mobile-drawer" tabindex="-1" id="mobileMenu">
        <div class="offcanvas-header"><a class="brand"
                href="index.php"><?php echo htmlspecialchars($clinicName); ?></a><button type="button" class="btn-close"
                data-bs-dismiss="offcanvas" aria-label="Close"></button></div>
        <div class="offcanvas-body">
            <div class="mobile-links">
                <?php foreach($navItems as $i=>$item): if(!empty($item['children'])): ?><div
                    class="accordion accordion-flush" id="mobileNav<?php echo $i; ?>">
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed"
                                data-bs-toggle="collapse"
                                data-bs-target="#mobileSub<?php echo $i; ?>"><?php echo htmlspecialchars($item['label']); ?></button>
                        </h2>
                        <div id="mobileSub<?php echo $i; ?>" class="accordion-collapse collapse">
                            <div class="accordion-body"><?php foreach($item['children'] as $child): ?><a
                                    href="<?php echo $child['href']; ?>"><?php echo htmlspecialchars($child['label']); ?></a><?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div><?php else: ?><a
                    href="<?php echo $item['href']; ?>"><?php echo htmlspecialchars($item['label']); ?></a><?php endif; endforeach; ?>
                <a class="btn-pink mt-3" href="<?php echo $bookingUrl; ?>">Book A Free Discovery Call</a>
            </div>
        </div>
    </div>