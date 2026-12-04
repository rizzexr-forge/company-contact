<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

    

    <header class="header">

        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="header__back">
            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/arrow-back.svg" alt="На главную">
        </a>

        <div class="container d-flex justify-content-center justify-content-lg-between align-items-center">
            <a href="#hero">
                <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/logo-mobile.svg" alt="Marvel Power Group" class="header__logo">
            </a>

            <nav class="header__nav d-none d-lg-flex gap-lg-4">
                <a href="#mission">Mission</a>
                <a href="#services">Services</a>
                <a href="#management">Management</a>
                <a href="#expertise">Expertise</a>
                <a href="#powerplay">The PowerPlay</a>
                <a href="#contact">Contact</a>
            </nav>

        </div>


        <button type="button" class="header__burger d-lg-none" aria-label="Открыть меню">
        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/burger.svg" alt="">
    </button>

    </header>







    <div class="menu d-lg-none">
    <div class="menu__top">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="menu__back">
            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/arrow-back.svg" alt="На главную">
        </a>

        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/logo-mobile-white.svg" alt="Marvel Power Group" class="menu__logo">

        <button type="button" class="menu__close" aria-label="Закрыть меню">
            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/close.svg" alt="">
        </button>
    </div>

    <nav class="menu__nav">
        <a href="#mission">Mission</a>
        <a href="#services">Services</a>
        <a href="#management">Management</a>
        <a href="#expertise">Expertise</a>
        <a href="#powerplay">The PowerPlay</a>
        <a href="#contact">Contact</a>
    </nav>

    <a href="#contact" class="hero__button">
        CONTACT US
        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/plug.svg" alt="">
    </a>
</div>






    <main>

        <section class="hero hero--electricity" id="hero">
            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/logo-white.svg" alt="" class="hero__logo">

            <h1>Electricity</h1>

            <p class="hero__text">
                <span class="d-none d-lg-inline">
                    Marvel is a strategic, commercially-focused advisory firm in the energy infrastructure<br>
                space. As tenured senior-level operators, we provide market intelligence, regulatory expertise<br>
                and transaction identification and execution services to investors, utilities, power producers<br>
                and large load users.
                </span>
                <span class="d-lg-none">
                    Marvel is a strategic, commercially-<br>
                    focused advisory firm in the energy<br>
                    infrastructure space. As tenured senior-<br>level operators, we provide market<br>
                    intelligence, regulatory expertise<br>
                    and transaction identification and<br>
                    execution services to investors, utilities,<br>
                    power producers and large load users.
                </span>
                
            </p>

            <a href="#contact" class="hero__button">
                CONTACT US
                <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/plug.svg" alt="">
            </a>

            <span class="hero__scroll">Scroll for more</span>
        </section>

        <section class="mission section" id="mission">
            <div class="container">
                <h2 class="section__title">Mission</h2>

                <div class="row g-4">
                    <div class="col-12 col-lg-6">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/mission-electricit.jpg" alt="Небоскребы" class="img-fluid w-100 mission__image">
                    </div>

                    <div class="col-12 col-lg-6 mission__text">
                        <p><strong>Marvel converts regulatory complexity and grid dynamics into practical, commercially-oriented strategies.</strong></p>
                        <p>We support market participants with navigating regulations and
                            executing power infrastructure projects. We specialize in translating
                            policy directives into deal strategy that captures substantial, often-
                            missed value.</p>
                        <p>As the industry’s only independent advisor with in-house experience
                            across utilities (PG&E), hyperscalers (Google), grid-tech (AMS,
                            EnerNOC) and global energy leaders (Shell, BP, Pattern), Marvel pairs
                            regulatory depth with commercial sophistication. This enables us to
                            uncover hidden value, anticipate friction points, and design solutions
                            that work across diverse market environments.</p>
                    </div>
                </div>

                <div class="row g-4 justify-content-center text-center mission__stats">
                    <div class="col-6 col-lg">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/stat-1.svg" alt="">
                        <h3>25 GW</h3>
                        <p>in enabled<br>transactions</p>
                    </div>
                    <div class="col-6 col-lg">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/stat-2.svg" alt="">
                        <h3>$20B</h3>
                        <p>in supported<br>deal value</p>
                    </div>
                    <div class="col-6 col-lg">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/stat-3.svg" alt="">
                        <h3>10+</h3>
                        <p>North American<br>utility clients</p>
                    </div>
                    <div class="col-6 col-lg">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/stat-4.svg" alt="">
                        <h3>60 Yrs</h3>
                        <p>of collective industry<br>experience</p>
                    </div>
                    <div class="col-6 col-lg">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/stat-5.svg" alt="">
                        <h3>100%</h3>
                        <p>independent and unbiased<br>advice</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="services section" id="services">
            <div class="container">
            
                <h2 class="section__title">Services</h2>
            
                <div class="row g-4 g-lg-4 g-lg-4 g-lg-4 g-lg-4 g-lg-5">
                    <div class="col-12 col-lg-6">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/service-1.svg" alt="">
                        <h3>Market Intelligence</h3>
                        <p><u>Report:</u> An investor-grade brief covering commercial activity in the data center–utility space, with a  deal-by-deal view of large-load transactions across U.S. jurisdictions. The brief examines utility tariff structures, large-load contracting pathways (e.g., ESAs), generation interconnection and physical/financial responsibility configurations, risk-allocation mapping, and regulatory stakeholder dynamics shaping time-to-power and overall project economics.</p>
                    </div>
                
                    <div class="col-12 col-lg-6">
                      <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/service-2.svg" alt="">
                      <h3>Regulatory and<br>Commercial Advisory</h3>
                      <p><u>Retainer:</u> Ongoing, forward-looking monitoring of regulatory proceedings and market developments, with direct translation into commercial strategy, deal implications, capital impact, and competitive positioning. Engagements structured as continuous support or "sprints".</p>
                    </div>
                </div>
            
                <hr class="services__line">
            
                <h3>Bespoke Mandates</h3>
            
                <div class="row g-4">
                    <div class="col-12 col-lg-6">
                        <h4>For Investors</h4>
                        <ul class="services__list">
                            <li>M&amp;A Due Diligence</li>
                            <li>Portfolio Company Advisor</li>
                        </ul>
                    </div>
                
                    <div class="col-12 col-lg-6">
                        <h4>For Utilities</h4>
                        <ul class="services__list">
                            <li>M&amp;Large-Load Inclusion Strategy</li>
                            <li>ROI/ROE Case Formation</li>
                        </ul>
                    </div>

                    <div class="col-12 col-lg-6">
                        <h4>For Power Producers</h4>
                        <ul class="services__list">
                            <li>M&amp;Stakeholder Relations and Offtake Strategy</li>
                            <li>Market Penetration and Positioning</li>
                        </ul>
                    </div>

                    <div class="col-12 col-lg-6">
                        <h4>For Power Users</h4>
                        <ul class="services__list">
                            <li>M&amp;Utility Relations and ESA Structuring</li>
                            <li>On and Off-site Power Arrangements</li>
                        </ul>
                    </div>
                </div>
            
                <p class="services__note">
                    For custom requests, please contact us at
                    <a href="mailto:info@marvelpowergroup.com">info@marvelpowergroup.com</a>
                </p>
            
            </div>
        </section>

        <section class="management section" id="management">
            <div class="container">

                <h2 class="section__title">Management</h2>

                <article class="team-card">
                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/katherine.png" alt="Katherine Ryzhaya" class="team-card__photo">

                    <div class="row g-4">
                        <div class="col-12 col-lg-6">
                            <div class="team-card__head">
                                <span class="team-card__meet">Meet Katherine →</span>
                                <h3>Katherine Ryzhaya</h3>
                                <span>Partner</span>
                            </div>
                            <p>Katherine Ryzhaya is a seasoned energy executive and serial entrepreneur with more than two decades of experience building infrastructure businesses and closing high-value, multi-party energy deals. Her career spans finance, utilities, grid-edge technology and commodity trading, giving her deep insight into commercial, regulatory, and operational levers that drive project success. </p>
                        </div>

                        <div class="col-12 col-lg-6 team-card__info">
                            <h4>Career History</h4>
                            <ul class="team-card__list">
                                <li>CEO, Renovar, <strong>Shell Digital Ventures</strong></li>
                                <li>CCO, <strong>Lightsource bp</strong></li>
                                <li>Co-Founder and CCO, <strong>AMS</strong>(acquired by Fluence, NASDAQ: FLNC)</li>
                                <li>VP and Director, <strong>Evolution Markets</strong></li>
                                <li>Principal, <strong>Pacific Gas and Electric Company</strong></li>
                            </ul>

                            <h4>Education</h4>
                            <ul class="team-card__list">
                                <li>BS, Finance, University of San Francisco</li>
                                <li>MBA, Finance, Duke University</li>
                            </ul>

                            <div class="d-flex justify-content-end gap-3">
                                <a href="https://www.linkedin.com/"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/linkedin.svg" alt="LinkedIn"></a>
                                <a href="https://mail.google.com"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/mail.svg" alt="Email"></a>
                            </div>
                        </div>
                    </div>
                </article>



                <article class="team-card">
                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/sam.png" alt="Sam Peelle" class="team-card__photo">

                    <div class="row g-4">
                        <div class="col-12 col-lg-6">
                            <div class="team-card__head">
                                <span class="team-card__meet">Meet Sam →</span>
                                <h3>Sam Peelle</h3>
                                <span>Partner</span>
                            </div>
                            <p>Sam Peelle is an accomplished energy markets practitioner with more than fifteen years of experience structuring large-scale power and gas transactions. His career spans power markets, renewable fuels, analytics and distributed energy solutions, providing him a thorough understanding of the commercial and policy differentiators that enable high value energy and infrastructure deals.</p>
                        </div>

                        <div class="col-12 col-lg-6 team-card__info">
                            <h4>Career History</h4>
                            <ul class="team-card__list">
                                <li>Director, <strong>AMS</strong>(acquired by Fluence, NASDAQ: FLNC)</li>
                                <li>Manager, <strong>EnerNOC</strong>(acquired by Enel, BIT: ENEL)</li>
                                <li>Regional Manager, <strong>United Technologies Corporation</strong></li>
                            </ul>

                            <h4>Education</h4>
                            <ul class="team-card__list">
                                <li>BA, Political Science, University of Pennsylvania</li>
                                <li>MBA, Finance, Babson College</li>
                            </ul>

                            <div class="d-flex justify-content-end gap-3">
                                <a href="https://www.linkedin.com/"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/linkedin.svg" alt="LinkedIn"></a>
                                <a href="https://mail.google.com"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/mail.svg" alt="Email"></a>
                            </div>
                        </div>
                    </div>
                </article>




                <article class="team-card">
                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/jonathan.png" alt="Jonathan Forrester " class="team-card__photo">

                    <div class="row g-4">
                        <div class="col-12 col-lg-6">
                            <div class="team-card__head">
                                <span class="team-card__meet">Meet Jonathan →</span>
                                <h3>Jonathan Forrester </h3>
                                <span>Partner</span>
                            </div>
                            <p>Jonathan Forrester has over 20 years of leadership experience in the energy industry managing complex development platforms and driving large transactions. A seasoned professional with deep segment expertise, Jon has spent the last several years help clients take advantage of explosive data center and industrial growth through architecting commercial strategy, utility engagement and project execution plans. </p>
                        </div>

                        <div class="col-12 col-lg-6 team-card__info">
                            <h4>Career History</h4>
                            <ul class="team-card__list">
                                <li>CEO, <strong>Four Post Renewables</strong></li>
                                <li>VP, <strong>Pattern Energy</strong></li>
                                <li>Business Development Lead, <strong>Google</strong></li>
                                <li>VP, <strong>Brightsource Energy</strong></li>
                                <li>Principal, <strong>Pacific Gas and Electric Company</strong></li>
                            </ul>

                            <h4>Education</h4>
                            <ul class="team-card__list">
                                <li>BA, University of California San Diego</li>
                                <li>MBA and MS, University of Michigan</li>
                            </ul>

                            <div class="d-flex justify-content-end gap-3">
                                <a href="https://www.linkedin.com/"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/linkedin.svg" alt="LinkedIn"></a>
                                <a href="https://mail.google.com"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/mail.svg" alt="Email"></a>
                            </div>
                        </div>
                    </div>
                </article>

            </div>
        </section>

        <section class="expertise section" id="expertise">
           <div class="container">

               <h2 class="section__title">Expertise</h2>

               <div class="row g-4 g-lg-4 g-lg-4 g-lg-4 g-lg-4 g-lg-5 align-items-center">

                   <div class="col-12 col-lg-7 order-2 order-lg-1">
                       <p><strong>Marvel is the only regulatory advisor that brings firsthand commercial experience from every seat at the decision table: utility negotiator, hyperscale load, independent power producer, technology expert and regulatory strategist.</strong></p>
                       <p>We understand the incentives, constraints, and approval pressures each party faces because we’ve <strong>operated inside these organizations,</strong> built their business cases, negotiated their agreements, and navigated their regulatory processes. This multidimensional perspective allows us to translate policy, tariff design, and interconnection realities into practical guidance that reflects how decisions are actually made. </p>
                       <p>Our work is grounded in commercial realism, not theory, and is designed to help clients anticipate issues, structure viable pathways, and engage with stakeholders in a way that aligns with real-world dynamics.</p>
                   </div>
               
                   <div class="col-12 col-lg-4 g-lg-4 g-lg-4 g-lg-4 g-lg-4 g-lg-5 order-1 order-lg-2">
                       <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/expertise-diagram.svg" class="img-fluid w-100"
                            alt="Utility Negotiator, Hyperscaler Energy Practitioner, Independent Power Producer, Technology Expert, Regulatory Strategist">
                   </div>
               
               </div>
           </div>
        </section>

        <section class="powerplay section" id="powerplay">
            <div class="container">

                <h2 class="section__title">The PowerPlay</h2>

                <div class="row g-4 g-lg-4 g-lg-4 g-lg-4 g-lg-4 g-lg-5">

                    <div class="col-12 col-lg-4 g-lg-4 g-lg-4 g-lg-4 g-lg-4 g-lg-5 order-2 order-lg-1">
                        <p class="powerplay__text">To download our latest PowerPlay, please fill out the following intake form</p>

                        <form class="powerplay__form">
                            <div class="row g-3">


                                
                                <div class="col-12 col-lg-6">
                                    <input type="text" name="firstName" class="form-control" placeholder="FIRST NAME *" aria-label="First name" required>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <input type="text" name="lastName" class="form-control" placeholder="LAST NAME *" aria-label="Last name" required>
                                </div>
                                <div class="col-12">
                                    <input type="text" name="companyName" class="form-control" placeholder="COMPANY NAME *" aria-label="Company name" required>
                                </div>
                                <div class="col-12">
                                    <input type="text" name="title" class="form-control" placeholder="TITLE *" aria-label="Title" required>
                                </div>
                                <div class="col-12">
                                    <input type="email" name="email" class="form-control" placeholder="EMAIL *" aria-label="Email" required>
                                </div>
                                <div class="col-12">
                                    <input type="tel" name="phone" class="form-control" placeholder="+1 (555) 123-4567" aria-label="Phone" required>
                                </div>




                                <div class="col-12">
                                    <div class="form-check">
                                        <input type="checkbox" name="subscribe" class="form-check-input" id="subscribe">
                                        <label class="form-check-label" for="subscribe">Get on our weekly distribution list</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="powerplay__button">
                                        DOWNLOAD POWERPLAY PDF
                                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/plug-yellow.svg" alt="">
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>

                    <div class="col-12 col-lg-4 g-lg-4 g-lg-4 g-lg-4 g-lg-4 g-lg-5 offset-lg-2 order-1 order-lg-2">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/powerplay-cover.png" alt="Обложка The PowerPlay" class="img-fluid w-100">
                    </div>

                </div>
            </div>
        </section>

        <section class="contact section" id="contact">
            <div class="container">
                <div class="row g-4">

                    <div class="col-12 col-lg-6">
                        <h2 class="section__title">Contact</h2>
                    </div>

                    <div class="col-12 col-lg-6">
                        <p class="contact__text">We love hearing from you.<br>Please send your notes and inquiries to</p>
                        <a href="mailto:info@marvelpowergroup.com" class="contact__email">info@marvelpowergroup.com</a>
                        <?php echo do_blocks( '<!-- wp:company/contact-form /-->' ); ?>
                    </div>

                </div>
            </div>
        </section>

    </main>
    <nav class="side-nav d-none d-xxl-flex" aria-label="Навигация по разделам">
    <a href="#hero">
        <span class="side-nav__number">01</span>
        <span class="side-nav__name">Electricity</span>
    </a>
    <a href="#mission">
        <span class="side-nav__number">02</span>
        <span class="side-nav__name">Mission</span>
    </a>
    <a href="#services">
        <span class="side-nav__number">03</span>
        <span class="side-nav__name">Services</span>
    </a>
    <a href="#management">
        <span class="side-nav__number">04</span>
        <span class="side-nav__name">Management</span>
    </a>
    <a href="#expertise">
        <span class="side-nav__number">05</span>
        <span class="side-nav__name">Expertise</span>
    </a>
    <a href="#powerplay">
        <span class="side-nav__number">06</span>
        <span class="side-nav__name">ThePowerPlay</span>
    </a>
    <a href="#contact">
        <span class="side-nav__number">07</span>
        <span class="side-nav__name">Contact</span>
    </a>
</nav>
<?php wp_footer(); ?>
</body>
</html>