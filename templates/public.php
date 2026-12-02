<?php declare(strict_types=1); ?>
<?php $assetVersion = '?v=' . rawurlencode($version['commit']); // Long browser caching, see public/.htaccess. ?>
<!DOCTYPE html>
<html lang="<?= e($i18n->lang) ?>">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($i18n->t('meta.description')) ?>">
    <meta name="author" content="Steven Cardini">
    <meta name="robots" content="noimageindex">

    <title><?= e($i18n->t('html.title')) ?></title>
    <link rel="canonical" href="<?= e("$baseUrl/$i18n->lang") ?>">
<?php foreach (I18n::LANGUAGES as $lang): ?>
    <link rel="alternate" hreflang="<?= e($lang) ?>" href="<?= e("$baseUrl/$lang") ?>">
<?php endforeach ?>
    <link rel="alternate" hreflang="x-default" href="<?= e("$baseUrl/") ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= e("$baseUrl/$i18n->lang") ?>">
    <meta property="og:title" content="<?= e($i18n->t('html.title')) ?>">
    <meta property="og:description" content="<?= e($i18n->t('meta.description')) ?>">
    <meta property="og:image" content="<?= e("$baseUrl/img/header-bg.jpg") ?>">
    <meta name="twitter:card" content="summary_large_image">
    <script type="application/ld+json"><?= json_encode([ // Escaping: AGENTS.md rule 2.
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => 'Steven Cardini',
        'url' => "$baseUrl/$i18n->lang",
        'jobTitle' => $i18n->t('about.subtitle'),
        'sameAs' => array_values($profiles),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR) ?></script>
    <link rel="shortcut icon" type="image/ico" href="/favicon.ico" />

    <!-- Bootstrap Core CSS -->
    <link href="/vendor/bootstrap/css/bootstrap.min.css<?= e($assetVersion) ?>" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="/vendor/font-awesome/css/font-awesome.min.css<?= e($assetVersion) ?>" rel="stylesheet" type="text/css">
<?php foreach (['montserrat/400', 'montserrat/700', 'roboto-slab/400', 'roboto-slab/700', 'noto-serif/400-italic'] as $font): ?>
    <link href="/vendor/fonts/<?= e($font) ?>.css<?= e($assetVersion) ?>" rel="stylesheet">
<?php endforeach ?>

    <!-- Galleria Theme CSS -->
    <link type="text/css" rel="stylesheet" href="/vendor/galleria/themes/classic/galleria.classic.css<?= e($assetVersion) ?>">
    
    <!-- Theme CSS -->
    <link href="/css/style.css<?= e($assetVersion) ?>" rel="stylesheet">

</head>

<body id="page-top" class="index" data-bs-spy="scroll" data-bs-target="#mainNav">

    <!-- Navigation -->
    <nav id="mainNav" class="navbar navbar-expand-md navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#page-top">Steven Cardini</a>
            <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false">
                <span class="visually-hidden">Toggle navigation</span> Menu <i class="fa fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#about"><?= e($i18n->t('menu.about')) ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#photos"><?= e($i18n->t('menu.photos')) ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact"><?= e($i18n->t('menu.contact')) ?></a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <header>
        <div class="container">
            <div class="intro-text">
                <div class="intro-lead-in"><?= e($i18n->t('intro.title')) ?></div>
                <h1>Steven Cardini</h1>
            </div>
        </div>
    </header>

    <!-- About Section -->
    <section id="about">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <a href="#contact" title="<?= e($i18n->t('menu.contact')) ?>"><i class="fa fa-envelope-square fa-3x" aria-hidden="true"></i></a>
<?php foreach ($profiles as $name => $url): ?>
                    <a href="<?= e($url) ?>" target="_blank" title="<?= e($name) ?>"><i class="fa fa-<?= e(strtolower($name)) ?>-square fa-3x" aria-hidden="true"></i></a>
<?php endforeach ?>
                    <h2 class="section-heading"><?= e($i18n->t('menu.about')) ?></h2>
                    <p class="section-subheading text-muted"><?= e($i18n->t('about.subtitle')) ?></p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <ul class="timeline">
                        <li>
                            <div class="timeline-image">
                                <img class="rounded-circle img-fluid" src="/img/about/matrix-356024_200.webp<?= e($assetVersion) ?>" width="200" height="200" loading="lazy" alt="">
                            </div>
                            <div class="timeline-panel">
                                <div class="timeline-heading">
                                    <p class="period"><?= e($i18n->t('about.item5.period')) ?></p>
                                    <h3 class="subheading"><?= e($i18n->t('about.item5.title')) ?></h3>
                                </div>
                                <div class="timeline-body">
                                    <p class="text-muted"><?= e($i18n->t('about.item5.description')) ?></p>
                                    <p class="text-muted"><a href="<?= e($profiles['GitHub']) ?>" target="_blank"><i class="fa fa-external-link" aria-hidden="true"></i>&nbsp;<?= e($i18n->t('about.item5.link')) ?></a></p>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-inverted">
                            <div class="timeline-image">
                                <img class="rounded-circle img-fluid" src="/img/about/3.webp<?= e($assetVersion) ?>" width="200" height="200" loading="lazy" alt="">
                            </div>
                            <div class="timeline-panel">
                                <div class="timeline-heading">
                                    <p class="period">2013 - 2017</p>
                                    <h3 class="subheading"><?= e($i18n->t('about.item4.title')) ?></h3>
                                </div>
                                <div class="timeline-body">
                                    <p class="text-muted"><?= e($i18n->t('about.item4.description')) ?><br /><strong><?= e($i18n->t('about.degree')) ?>:</strong> <?= e($i18n->t('about.item4.degree')) ?></p>
                                    <p class="text-muted"><a href="/doc/20180118_cardini-steven_bachelor-thesis.pdf" target="_blank"><i class="fa fa-external-link" aria-hidden="true"></i>&nbsp;<?= e($i18n->t('about.item4.link')) ?></a></p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="timeline-image">
                                <img class="rounded-circle img-fluid" src="/img/about/flag-1192646_640.webp<?= e($assetVersion) ?>" width="200" height="200" loading="lazy" alt="">
                            </div>
                            <div class="timeline-panel">
                                <div class="timeline-heading">
                                    <p class="period">2012 - 2017</p>
                                    <h3 class="subheading"><?= e($i18n->t('about.item3.title')) ?></h3>
                                </div>
                                <div class="timeline-body">
                                    <p class="text-muted"><?= e($i18n->t('about.item3.description')) ?></p>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-inverted">
                            <div class="timeline-image">
                                <img class="rounded-circle img-fluid" src="/img/about/bacteria-67659_200.webp<?= e($assetVersion) ?>" width="200" height="200" loading="lazy" alt="">
                            </div>
                            <div class="timeline-panel">
                                <div class="timeline-heading">
                                    <p class="period">2010 - 2012</p>
                                    <h3 class="subheading"><?= e($i18n->t('about.item2.title')) ?></h3>
                                </div>
                                <div class="timeline-body">
                                    <p class="text-muted"><?= e($i18n->t('about.item2.description')) ?><br /><strong><?= e($i18n->t('about.degree')) ?>:</strong> <?= e($i18n->t('about.item2.degree')) ?></p>
                                    <p class="text-muted"><a href="/doc/20120312_cardini-steven_master-thesis.pdf" target="_blank"><i class="fa fa-external-link" aria-hidden="true"></i>&nbsp;<?= e($i18n->t('about.item2.link')) ?></a></p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="timeline-image">
                                <img class="rounded-circle img-fluid" src="/img/about/dna-163466_200.webp<?= e($assetVersion) ?>" width="200" height="200" loading="lazy" alt="">
                            </div>
                            <div class="timeline-panel">
                                <div class="timeline-heading">
                                    <p class="period">2007 - 2010</p>
                                    <h3 class="subheading"><?= e($i18n->t('about.item1.title')) ?></h3>
                                </div>
                                <div class="timeline-body">
                                    <p class="text-muted"><?= e($i18n->t('about.item1.description')) ?><br /><strong><?= e($i18n->t('about.degree')) ?>:</strong> <?= e($i18n->t('about.item1.degree')) ?></p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Photos Section -->
    <section id="photos" class="bg-light-gray">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="section-heading"><?= e($i18n->t('menu.photos')) ?></h2>
                    <p class="section-subheading text-muted"><?= e($i18n->t('photos.subtitle')) ?></p>
                </div>
            </div>
            <div class="row">
                
                <?php foreach ($albums as $id => $album): ?>
                    <?php $front = ($album['front-photo'] ?? '') !== ''
                        ? '/albums/' . rawurlencode((string) $id) . '/front/' . rawurlencode($album['front-photo'])
                        : '/albums/front.png'; ?>
                    <div class="col-md-4 col-sm-6 photo-item">
                        <a href="#photos-<?= e($id) ?>" class="photo-link" data-bs-toggle="modal">
                            <img src="<?= e($front) ?>" class="img-fluid" loading="lazy" alt="<?= e($album['titles'][$i18n->lang] ?? '') ?>">
                        </a>
                        <div class="photo-caption">
                            <h3><?= e($album['titles'][$i18n->lang] ?? '') ?></h3>
                            <p class="text-muted"><?= e($album['captions'][$i18n->lang] ?? '') ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="section-heading"><?= e($i18n->t('menu.contact')) ?></h2>
                    <p class="section-subheading text-muted"><?= e($i18n->t('contact.subtitle')) ?></p>
                </div>
            </div>
            

            <div id="success" data-sent-message="<?= e($i18n->t('form.sent')) ?>" data-error-message="<?= e($i18n->t('form.no.response')) ?>" data-close-label="<?= e($i18n->t('buttons.close')) ?>"></div>
            <div class="row" id="contact-container">
                <div class="col-lg-12">
                    <form name="sentMessage" id="contactForm" novalidate>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <textarea class="form-control" placeholder="<?= e($i18n->t('form.message.label')) ?>" id="message" required data-validation-required-message="<?= e($i18n->t('form.message.required')) ?>"></textarea>
                                    <p class="help-block text-danger"></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="<?= e($i18n->t('form.name.label')) ?>" id="name" required data-validation-required-message="<?= e($i18n->t('form.name.required')) ?>">
                                    <p class="help-block text-danger"></p>
                                </div>
                                <div class="form-group">
                                    <input type="email" class="form-control" placeholder="<?= e($i18n->t('form.email.label')) ?>" id="email" required data-validation-required-message="<?= e($i18n->t('form.email.required')) ?>" data-validation-validemail-message="<?= e($i18n->t('form.email.invalid')) ?>">
                                    <p class="help-block text-danger"></p>
                                </div>
                                <input type="hidden" id="csrf_token" value="<?= e($csrfToken) ?>">
                                <div class="d-none" aria-hidden="true">
                                    <input type="text" id="website" tabindex="-1" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-12 text-center">
                                <button type="submit" class="btn btn-xl"><?= e($i18n->t('form.button.send')) ?>&nbsp;&nbsp;&nbsp;<i class="fa fa-envelope" aria-hidden="true"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <ul class="list-inline social-buttons">
<?php foreach ($profiles as $name => $url): ?>
                        <li class="list-inline-item"><a href="<?= e($url) ?>" target="_blank" title="<?= e($name) ?>"><i class="fa fa-<?= e(strtolower($name)) ?>"></i></a>
                        </li>
<?php endforeach ?>
                    </ul>
                </div>
                <div class="col-md-6">
                    <ul class="list-inline quicklinks">
                        <li class="list-inline-item">
                          <a href="#impressum" data-bs-toggle="modal"><?= e($i18n->t('impressum.title')) ?></a>
                        </li>
                        <li class="list-inline-item">|</li>
                        <li class="list-inline-item">
                          <?php if ($i18n->lang === 'en'): ?>
                          <a class="switch-language" href="/de">Deutsch</a>
                          <?php else: ?>
                          <a class="switch-language" href="/en">English</a>
                          <?php endif; ?>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <!-- Photo Modals -->

    <?php foreach (array_keys($albums) as $id): ?>
    <div id="photos-<?= e($id) ?>" class="modal fade modal-photo" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="galleria"></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <!-- Impressum Modal -->

    <div id="impressum" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title"><?= e($i18n->t('impressum.title')) ?></h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= e($i18n->t('buttons.close')) ?>"></button>
      </div>
      <div class="modal-body">
        <?php foreach ($i18n->sections('impressum.sections') as $section): ?>
        <h3><?= e($section['title']) ?></h3>
        <?php foreach ($section['paragraphs'] as $paragraph): ?>
        <p><?= e(str_replace('{year}', substr($version['date'], 0, 4), $paragraph)) ?></p>
        <?php endforeach; ?>
        <?php endforeach; ?>
        <p class="text-muted small">Version <?= e($version['commit']) ?> (<?= e($version['date']) ?>)</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?= e($i18n->t('buttons.close')) ?></button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


    <!-- jQuery -->
    <script src="/vendor/jquery/jquery.min.js<?= e($assetVersion) ?>"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="/vendor/bootstrap/js/bootstrap.min.js<?= e($assetVersion) ?>"></script>

    <!-- Galleria JavaScript -->
    <script src="/vendor/galleria/galleria.min.js<?= e($assetVersion) ?>"></script>

    <!-- Theme JavaScript -->
    <script src="/js/agency.js<?= e($assetVersion) ?>"></script>

    <!-- Custom JavaScript -->
    <script src="/js/custom.js<?= e($assetVersion) ?>"></script>

    <!-- Contact Form JavaScript -->
    <script src="/js/jqBootstrapValidation.js<?= e($assetVersion) ?>"></script>
    <script src="/js/contact_me.js<?= e($assetVersion) ?>"></script>
    
</body>

</html>
