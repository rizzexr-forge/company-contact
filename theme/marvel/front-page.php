<?php $uri = esc_url( get_template_directory_uri() ); ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

    <main class="home">

        <picture>
            <source media="(min-width: 992px)" srcset="<?php echo $uri; ?>/assets/icons/logo-desktop.svg">
            <img class="home__logo" src="<?php echo $uri; ?>/assets/icons/logo-mobile.svg" alt="Marvel Power Group">
        </picture>

        <div class="row g-0">

            <section class="home__card home__card--electricity col-12 col-lg-6">
                <div class="home__content">
                    <h2>
                        <span class="d-none d-lg-inline">Electricity &amp;<br>Natural Gas</span>
                        <span class="d-lg-none">Electricity</span>
                    </h2>
                    <p>Commercial &amp; Regulatory Advisory</p>

                    <a href="<?php echo esc_url( home_url( '/electricity/' ) ); ?>" class="home__button">
                        EXPLORE MORE
                        <img src="<?php echo $uri; ?>/assets/icons/plug.svg" alt="">
                    </a>
                </div>
            </section>

            <section class="home__card home__card--renewable col-12 col-lg-6">
                <div class="home__content">
                    <h2>
                        <span class="d-none d-lg-inline">RNG &amp;<br>Environmental Commodities</span>
                        <span class="d-lg-none">Renewable Natural Gas</span>
                    </h2>
                    <p>Brokerage &amp; Structured Transactions</p>

                    <a href="<?php echo esc_url( home_url( '/renewable/' ) ); ?>" class="home__button">
                        EXPLORE MORE
                        <img src="<?php echo $uri; ?>/assets/icons/flame.svg" alt="">
                    </a>
                </div>
            </section>

        </div>

    </main>

    <?php wp_footer(); ?>
</body>
</html>