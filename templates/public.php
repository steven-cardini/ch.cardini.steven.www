<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="<?= e($i18n->lang) ?>">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($i18n->t('meta.description')) ?>">
    <meta name="author" content="Steven Cardini">
    <meta name="robots" content="noimageindex">

    <title><?= e($i18n->t('html.title')) ?></title>
    <link rel="shortcut icon" type="image/ico" href="/favicon.ico" />

    <!-- Bootstrap Core CSS -->
    <link href="/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="/vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css">
    <link href='https://fonts.googleapis.com/css?family=Kaushan+Script' rel='stylesheet' type='text/css'>
    <link href='https://fonts.googleapis.com/css?family=Droid+Serif:400,700,400italic,700italic' rel='stylesheet' type='text/css'>
    <link href='https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700' rel='stylesheet' type='text/css'>

    <!-- Galleria Theme CSS -->
    <link type="text/css" rel="stylesheet" href="/vendor/galleria/themes/classic/galleria.classic.css">
    
    <!-- Theme CSS -->
    <link href="/css/style.css" rel="stylesheet">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body id="page-top" class="index">

    <!-- Navigation -->
    <nav id="mainNav" class="navbar navbar-default navbar-custom navbar-fixed-top">
        <div class="container">
            <!-- Brand and toggle get grouped for better mobile display -->
            <div class="navbar-header page-scroll">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
                    <span class="sr-only">Toggle navigation</span> Menu <i class="fa fa-bars"></i>
                </button>
                <a class="navbar-brand page-scroll" href="#page-top">Steven Cardini</a>
            </div>

            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav navbar-right">
                    <li class="hidden">
                        <a href="#page-top"></a>
                    </li>
                    <li>
                        <a class="page-scroll" href="#about"><?= e($i18n->t('menu.about')) ?></a>
                    </li>
                    <li>
                        <a class="page-scroll" href="#photos"><?= e($i18n->t('menu.photos')) ?></a>
                    </li>
                    <li>
                        <a class="page-scroll" href="#contact"><?= e($i18n->t('menu.contact')) ?></a>
                    </li>
                </ul>
            </div>
            <!-- /.navbar-collapse -->
        </div>
        <!-- /.container-fluid -->
    </nav>

    <!-- Header -->
    <header>
        <div class="container">
            <div class="intro-text">
                <div class="intro-lead-in"><?= e($i18n->t('intro.title')) ?></div>
            </div>
        </div>
    </header>

    <!-- About Section -->
    <section id="about">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <a class="page-scroll" href="#contact" title="<?= e($i18n->t('menu.contact')) ?>"><i class="fa fa-envelope-square fa-3x" aria-hidden="true"></i></a>
                    <a href="https://www.linkedin.com/in/steven-cardini" target="_blank" title="Linked-in"><i class="fa fa-linkedin-square fa-3x" aria-hidden="true"></i></a>
                    <a href="https://www.xing.com/profile/Steven_Cardini" target="_blank" title="Xing"><i class="fa fa-xing-square fa-3x" aria-hidden="true"></i></a>
                    <a href="https://github.com/steven-cardini/" target="_blank" title="GitHub"><i class="fa fa-github-square fa-3x" aria-hidden="true"></i></a>
                    <h2 class="section-heading"><?= e($i18n->t('menu.about')) ?></h2>
                    <h3 class="section-subheading text-muted"><?= e($i18n->t('about.subtitle')) ?></h3>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <ul class="timeline">
                        <li>
                            <div class="timeline-image">
                                <img class="img-circle img-responsive" src="/img/about/dna-163466_200.jpg" alt="">
                            </div>
                            <div class="timeline-panel">
                                <div class="timeline-heading">
                                    <h4>2007 - 2010</h4>
                                    <h4 class="subheading"><?= e($i18n->t('about.item1.title')) ?></h4>
                                </div>
                                <div class="timeline-body">
                                    <p class="text-muted"><?= e($i18n->t('about.item1.description')) ?><br /><strong><?= e($i18n->t('about.degree')) ?>:</strong> <?= e($i18n->t('about.item1.degree')) ?></p>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-inverted">
                            <div class="timeline-image">
                                <img class="img-circle img-responsive" src="/img/about/bacteria-67659_200.jpg" alt="">
                            </div>
                            <div class="timeline-panel">
                                <div class="timeline-heading">
                                    <h4>2010 - 2012</h4>
                                    <h4 class="subheading"><?= e($i18n->t('about.item2.title')) ?></h4>
                                </div>
                                <div class="timeline-body">
                                    <p class="text-muted"><?= e($i18n->t('about.item2.description')) ?><br /><strong><?= e($i18n->t('about.degree')) ?>:</strong> <?= e($i18n->t('about.item2.degree')) ?></p>
                                    <p class="text-muted"><a href="/doc/20120312_cardini-steven_master-thesis.pdf" target="_blank"><i class="fa fa-external-link" aria-hidden="true"></i>&nbsp;<?= e($i18n->t('about.item2.link')) ?></a></p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="timeline-image">
                                <img class="img-circle img-responsive" src="/img/about/flag-1192646_640.jpg" alt="">
                            </div>
                            <div class="timeline-panel">
                                <div class="timeline-heading">
                                    <h4>2012 - 2017</h4>
                                    <h4 class="subheading"><?= e($i18n->t('about.item3.title')) ?></h4>
                                </div>
                                <div class="timeline-body">
                                    <p class="text-muted"><?= e($i18n->t('about.item3.description')) ?></p>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-inverted">
                            <div class="timeline-image">
                                <img class="img-circle img-responsive" src="/img/about/3.jpg" alt="">
                            </div>
                            <div class="timeline-panel">
                                <div class="timeline-heading">
                                    <h4>2013 - 2017</h4>
                                    <h4 class="subheading"><?= e($i18n->t('about.item4.title')) ?></h4>
                                </div>
                                <div class="timeline-body">
                                    <p class="text-muted"><?= e($i18n->t('about.item4.description')) ?><br /><strong><?= e($i18n->t('about.degree')) ?>:</strong> <?= e($i18n->t('about.item4.degree')) ?></p>
                                    <p class="text-muted"><a href="/doc/20180118_cardini-steven_bachelor-thesis.pdf" target="_blank"><i class="fa fa-external-link" aria-hidden="true"></i>&nbsp;<?= e($i18n->t('about.item4.link')) ?></a></p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="timeline-image">
                                <img class="img-circle img-responsive" src="/img/about/matrix-356024_200.jpg" alt="">
                            </div>
                            <div class="timeline-panel">
                                <div class="timeline-heading">
                                    <h4>2018</h4>
                                    <h4 class="subheading"><?= e($i18n->t('about.item5.title')) ?></h4>
                                </div>
                                <div class="timeline-body">
                                    <p class="text-muted"><?= e($i18n->t('about.item5.description')) ?></p>
                                    <p class="text-muted"><a href="https://github.com/steven-cardini/" target="_blank"><i class="fa fa-external-link" aria-hidden="true"></i>&nbsp;<?= e($i18n->t('about.item5.link')) ?></a></p>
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
                    <h3 class="section-subheading text-muted"><?= e($i18n->t('photos.subtitle')) ?></h3>
                </div>
            </div>
            <div class="row">
                
                <?php foreach ($albums as $id => $album): ?>
                    <?php $front = ($album['front-photo'] ?? '') !== ''
                        ? '/albums/' . rawurlencode((string) $id) . '/front/' . rawurlencode($album['front-photo'])
                        : '/albums/front.png'; ?>
                    <div class="col-md-4 col-sm-6 photo-item">
                        <a href="#photos-<?= e($id) ?>" class="photo-link" data-toggle="modal">
                            <img src="<?= e($front) ?>" class="img-responsive" alt="">
                        </a>
                        <div class="photo-caption">
                            <h4><?= e($album['titles'][$i18n->lang] ?? '') ?></h4>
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
                    <h3 class="section-subheading text-muted"><?= e($i18n->t('contact.subtitle')) ?></h3>
                </div>
            </div>
            

            <div id="success"></div>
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
                                    <input type="email" class="form-control" placeholder="<?= e($i18n->t('form.email.label')) ?>" id="email" required data-validation-required-message="<?= e($i18n->t('form.email.required')) ?>">
                                    <p class="help-block text-danger"></p>
                                </div>
                                <input type="hidden" id="csrf_token" value="<?= e($csrfToken) ?>">
                                <div class="hidden" aria-hidden="true">
                                    <input type="text" id="website" tabindex="-1" autocomplete="off">
                                </div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="col-lg-12 text-center">
                                <button type="submit" class="btn btn-xl"><?= e($i18n->t('form.button.send')) ?>&nbsp;&nbsp;&nbsp;<span class="glyphicon glyphicon-envelope" aria-hidden="true"></span></button>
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
                <div class="col-md-4">
                    <span class="copyright">Copyright &copy; <?= e(substr($version['date'], 0, 4)) ?> Steven Cardini</span>
                </div>
                <div class="col-md-4">
                    <ul class="list-inline social-buttons">
                        <li><a href="https://www.linkedin.com/in/steven-cardini" target="_blank" title="Linked-in"><i class="fa fa-linkedin"></i></a>
                        </li>
                        <li><a href="https://www.xing.com/profile/Steven_Cardini" target="_blank" title="Xing"><i class="fa fa-xing"></i></a>
                        </li>
                        <li><a href="https://github.com/steven-cardini/" target="_blank" title="GitHub"><i class="fa fa-github"></i></a>
                        </li>                    
                    </ul>
                </div>
                <div class="col-md-4">
                    <ul class="list-inline quicklinks">
                        <li>
                          <a href="#impressum" data-toggle="modal"><?= e($i18n->t('impressum.title')) ?></a>
                        </li>
                        <li>|</li>
                        <li>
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
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><?= e($i18n->t('impressum.title')) ?></h4>
      </div>
      <div class="modal-body">
        <?php foreach ($i18n->sections('impressum.sections') as $section): ?>
        <h3><?= e($section['title']) ?></h3>
        <?php foreach ($section['paragraphs'] as $paragraph): ?>
        <p><?= e($paragraph) ?></p>
        <?php endforeach; ?>
        <?php endforeach; ?>
        <p class="text-muted small">Version <?= e($version['commit']) ?> (<?= e($version['date']) ?>)</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"><?= e($i18n->t('buttons.close')) ?></button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


    <!-- jQuery -->
    <script src="/vendor/jquery/jquery.min.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="/vendor/bootstrap/js/bootstrap.min.js"></script>

    <!-- Plugin JavaScript -->
    <script src="/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Galleria JavaScript -->
    <script src="/vendor/galleria/galleria.min.js"></script>

    <!-- Theme JavaScript -->
    <script src="/js/agency.js"></script>

    <!-- Custom JavaScript -->
    <script src="/js/custom.js"></script>

    <!-- Contact Form JavaScript -->
    <script src="/js/jqBootstrapValidation.js"></script>
    <script src="/js/contact_me.js"></script>
    
</body>

</html>
