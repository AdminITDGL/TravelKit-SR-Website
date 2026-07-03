<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/seo.php';
require_once __DIR__ . '/meta.php';
require_once __DIR__ . '/schema.php';
require_once __DIR__ . '/analytics.php';
?>
<!DOCTYPE html>
<html lang="<?= tksr_e(TKSR_LANGUAGE) ?>" dir="ltr" class="no-js">
<head>
    <?php tksr_render_meta(); ?>
    <?php tksr_render_seo(); ?>

    <!-- Google Fonts -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap">

    <!-- Bootstrap 5.3.3 -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          crossorigin="anonymous">

    <!-- Font Awesome 6 Free -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
          crossorigin="anonymous" referrerpolicy="no-referrer">

    <!-- TravelKit SR — CSS bundle (variables must load first) -->
    <link rel="stylesheet" href="<?= tksr_attr(tksr_asset('css/variables.css')) ?>">
    <link rel="stylesheet" href="<?= tksr_attr(tksr_asset('css/global.css')) ?>">
    <link rel="stylesheet" href="<?= tksr_attr(tksr_asset('css/components.css')) ?>">
    <link rel="stylesheet" href="<?= tksr_attr(tksr_asset('css/animations.css')) ?>">
    <link rel="stylesheet" href="<?= tksr_attr(tksr_asset('css/utilities.css')) ?>">
    <link rel="stylesheet" href="<?= tksr_attr(tksr_asset('css/responsive.css')) ?>">

    <?php tksr_render_schema(); ?>
    <?php tksr_render_analytics_head(); ?>
</head>
<body class="tk-body" data-page="<?= tksr_e(tksr_current_page()) ?>">
    <?php tksr_render_analytics_body(); ?>

    <a class="tk-skip-link" href="#main">Ga direct naar de inhoud</a>

    <?php require_once __DIR__ . '/navigation.php'; ?>

    <main id="main" class="tk-main" role="main">
