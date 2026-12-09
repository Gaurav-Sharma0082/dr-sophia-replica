<?php require __DIR__ . '/header.php'; ?>
<main id="top">
    <section class="hero-section">
        <div class="hero-photo"></div>
        <div class="hero-copy">
            <h1>Helping Women<br>Feel Their Best.</h1>
            <p>PERSONALIZED HEALTHCARE TO UNLEASH YOUR POTENTIAL.</p><a class="btn-pink"
                href="<?php echo $bookingUrl; ?>">Book A Free Discovery Call</a>
        </div>
    </section>

    <section class="about-section section-pad" id="about">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-4"><img class="about-photo" src="assets/images/profile.jpg"
                        alt="Dr. Sophia Chachula seated with a cup"></div>
                <div class="col-lg-8 about-copy">
                    <h2>Meet Dr. Sophia Chachula, ND</h2>
                    <h3>IT’S TIME TO UNLEASH YOUR POTENTIAL.</h3>
                    <p>Dr. Sophia Chachula, ND is passionate about helping women optimize their own health and wellness
                        to become their best selves. Dr. Chachula’s, ND clinical practice focuses on women’s health and
                        wellness, with a special interest in optimizing fertility, pregnancy and newborn care, as well
                        as addressing hormonal dysfunctions, including: PCOS, acne, thyroid conditions, and digestive
                        disorders.</p><img class="affiliations" src="assets/images/affiliations.jpg"
                        alt="Professional association affiliations"><a class="btn-pink" href="#about">Learn More</a>
                </div>
            </div>
        </div>
    </section>

    <section class="focus-section section-pad" id="clinical-focus">
        <div class="container">
            <div class="section-heading"><span>CLINICAL FOCUS</span>
                <h2>Start Your Wellness Journey.</h2>
            </div>
            <div class="row g-4 focus-grid">
                <?php foreach($focusCards as $card): ?><div class="col-12 col-sm-6 col-lg-3">
                    <article class="focus-card"><img src="assets/images/<?php echo $card['image']; ?>"
                            alt="<?php echo htmlspecialchars($card['title']); ?>">
                        <div class="focus-card-body">
                            <h3><?php echo htmlspecialchars($card['title']); ?></h3>
                            <p><?php echo htmlspecialchars($card['desc']); ?></p><a class="btn-pink btn-small"
                                href="#conditions">Click Here</a>
                        </div>
                    </article>
                </div><?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="cta-banner">
        <div class="container"><span>LET’S CONNECT TO EXPLORE HOW</span>
            <h2>We Can Work Together.</h2><a class="btn-light-pink" href="<?php echo $bookingUrl; ?>">Book A Free
                Discovery Session</a>
        </div>
    </section>

    <section class="services-section section-pad" id="services">
        <div class="container">
            <div class="section-heading"><span>SERVICES</span>
                <h2>Healing Your Body. Inside. Out.</h2>
            </div>
            <div id="servicesCarousel" class="carousel slide services-carousel" data-bs-ride="false">
                <div class="carousel-inner">
                    <?php foreach($services as $i=>$service): ?><div
                        class="carousel-item <?php echo $i===0?'active':''; ?>">
                        <article class="service-slide"><img src="assets/images/<?php echo $service['image']; ?>"
                                alt="<?php echo htmlspecialchars($service['title']); ?>">
                            <h3><?php echo htmlspecialchars($service['title']); ?></h3>
                            <p><?php echo htmlspecialchars($service['desc']); ?></p><a class="btn-pink"
                                href="#services">Learn More</a>
                        </article>
                    </div><?php endforeach; ?>
                </div><button class="carousel-control-prev" type="button" data-bs-target="#servicesCarousel"
                    data-bs-slide="prev"><span class="carousel-control-prev-icon"></span><span
                        class="visually-hidden">Previous</span></button><button class="carousel-control-next"
                    type="button" data-bs-target="#servicesCarousel" data-bs-slide="next"><span
                        class="carousel-control-next-icon"></span><span class="visually-hidden">Next</span></button>
                <div class="carousel-indicators service-dots"><?php foreach($services as $i=>$service): ?><button
                        type="button" data-bs-target="#servicesCarousel" data-bs-slide-to="<?php echo $i; ?>"
                        class="<?php echo $i===0?'active':''; ?>"
                        aria-label="Slide <?php echo $i+1; ?>"></button><?php endforeach; ?></div>
            </div>
        </div>
    </section>

    <section class="naturopathic-section section-pad">
        <div class="container text-center">
            <h2>What Is Naturopathic Medicine?</h2>
            <p>Naturopathic medicine is a distinctive healthcare profession that combines natural and holistic
                treatments with modern scientific research. Naturopathic medicine supports the body by using natural
                therapies to promote healing and assist in disease treatment. Naturopathic doctors focus on treating the
                body as a whole and getting to the root cause of symptoms.</p>
            <p>A naturopathic doctor is a licensed healthcare professional that has completed accreditation by the
                Government of Ontario. Naturopathic doctors in Ontario are regulated by the College of Naturopaths of
                Ontario. The term “naturopathic doctor” as well as “ND” and “naturopath” are all regulated and protected
                titles in Ontario, meaning that only a person who has completed appropriate designation can qualify to
                use these terms.</p>
        </div>
    </section>

    <section class="conditions-section section-pad" id="conditions">
        <div class="container">
            <div class="section-heading">
                <h2>Some Of The Conditions Treated</h2>
            </div>
            <div class="conditions-panel">
                <div class="condition-tabs nav flex-column nav-pills" id="condition-tabs" role="tablist"
                    aria-orientation="vertical">
                    <?php foreach($conditions as $i=>$condition): ?><button
                        class="nav-link <?php echo $i===0?'active':''; ?>" id="condition-tab-<?php echo $i; ?>"
                        data-bs-toggle="pill" data-bs-target="#condition-pane-<?php echo $i; ?>" type="button"
                        role="tab" aria-controls="condition-pane-<?php echo $i; ?>"
                        aria-selected="<?php echo $i===0?'true':'false'; ?>"><?php echo htmlspecialchars($condition['title']); ?></button><?php endforeach; ?>
                </div>
                <div class="tab-content condition-content" id="condition-content">
                    <?php foreach($conditions as $i=>$condition): ?><div
                        class="tab-pane fade <?php echo $i===0?'show active':''; ?>"
                        id="condition-pane-<?php echo $i; ?>" role="tabpanel"
                        aria-labelledby="condition-tab-<?php echo $i; ?>">
                        <div class="condition-icon"><i class="bi bi-heart-pulse"></i></div>
                        <div>
                            <h3><?php echo htmlspecialchars($condition['title']); ?></h3>
                            <p><?php echo htmlspecialchars($condition['desc']); ?></p>
                            <p>Care is individualized and focuses on understanding contributing factors and supporting
                                overall health and wellbeing.</p>
                        </div>
                    </div><?php endforeach; ?></div>
            </div>
        </div>
    </section>

    <section class="faq-section section-pad" id="faqs">
        <div class="container">
            <div class="section-heading"><span>FAQ’S</span>
                <h2>Frequently Ask Questions</h2>
            </div>
            <div class="accordion faq-accordion" id="faqAccordion">
                <?php $faqIndex=0; while($faqIndex < count($faqs)): $faq=$faqs[$faqIndex]; ?><div
                    class="accordion-item">
                    <h3 class="accordion-header"><button
                            class="accordion-button <?php echo $faqIndex===2?'':'collapsed'; ?>" type="button"
                            data-bs-toggle="collapse" data-bs-target="#faq-<?php echo $faqIndex; ?>"
                            aria-expanded="<?php echo $faqIndex===2?'true':'false'; ?>"><?php echo htmlspecialchars($faq['q']); ?></button>
                    </h3>
                    <div id="faq-<?php echo $faqIndex; ?>"
                        class="accordion-collapse collapse <?php echo $faqIndex===2?'show':''; ?>"
                        data-bs-parent="#faqAccordion">
                        <div class="accordion-body"><?php echo htmlspecialchars($faq['a']); ?></div>
                    </div>
                </div><?php $faqIndex++; endwhile; ?>
            </div><a class="btn-pink faq-more" href="#faqs">View More FAQ’s</a>
        </div>
    </section>

    <section class="blog-section section-pad" id="blog">
        <div class="container">
            <div class="blog-heading">
                <div><span>BLOGS</span>
                    <h2>Recent Blog</h2>
                </div><a class="btn-pink" href="#blog">See All Blogs</a>
            </div>
            <div class="row g-4">
                <?php $blogIndex=0; while($blogIndex < count($blogs)): $blog=$blogs[$blogIndex]; ?><div
                    class="col-md-4">
                    <article class="blog-card"><img src="assets/images/<?php echo $blog['image']; ?>"
                            alt="<?php echo htmlspecialchars($blog['title']); ?>">
                        <div class="blog-card-body">
                            <h3><?php echo htmlspecialchars($blog['title']); ?></h3>
                            <div class="blog-date"><i class="bi bi-calendar3"></i>
                                <?php echo htmlspecialchars($blog['date']); ?></div><a class="outline-pink"
                                href="#blog">Read More</a>
                        </div>
                    </article>
                </div><?php $blogIndex++; endwhile; ?>
            </div>
        </div>
    </section>

    <section class="instagram-section">
        <div class="container">
            <div class="instagram-title">
                <h2>Follow Me On Instagram!</h2><span>– DR.SOPHIA.ND</span>
                <div><a href="https://www.instagram.com/dr.sophia.nd/" aria-label="Instagram"><i
                            class="bi bi-instagram"></i></a><a href="#" aria-label="LinkedIn"><i
                            class="bi bi-linkedin"></i></a></div>
            </div><a href="https://www.instagram.com/dr.sophia.nd/"><img src="assets/images/instagram-strip.jpg"
                    alt="Dr. Sophia Chachula Instagram posts"></a>
        </div>
    </section>
</main>
<?php require __DIR__ . '/footer.php'; ?>