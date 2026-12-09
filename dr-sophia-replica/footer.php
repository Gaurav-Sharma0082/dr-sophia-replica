<footer class="site-footer">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-5 footer-contact"><a class="brand"
                    href="index.php"><?php echo htmlspecialchars($clinicName); ?></a>
                <p><?php echo htmlspecialchars($address); ?></p>
                <p>Call us: <a href="tel:#"><?php echo $phone; ?></a></p>
                <p>Email us: <a href="mailto:#"><?php echo $email; ?></a></p>
            </div>
            <div class="col-6 col-lg-2">
                <h3>CLINICAL FOCUS</h3>
                <?php foreach(['Hormones','Fertility','Pregnancy & Newborn','Digestion','Skin'] as $link): ?><a
                    href="#clinical-focus"><?php echo $link; ?></a><?php endforeach; ?>
            </div>
            <div class="col-6 col-lg-3">
                <h3>SERVICES</h3><?php foreach($services as $service): ?><a
                    href="#services"><?php echo htmlspecialchars($service['title']); ?></a><?php endforeach; ?>
            </div>
            <div class="col-6 col-lg-2">
                <h3>QUICK LINKS</h3>
                <?php foreach(['Home'=>'#top','About'=>'#about','Blog'=>'#blog','FAQs'=>'#faqs','Contact'=>'mailto:'.$email,'Sitemap'=>'#'] as $label=>$link): ?><a
                    href="<?php echo $link; ?>"><?php echo $label; ?></a><?php endforeach; ?>
            </div>
        </div>
        <div class="copyright">© <?php echo date('Y'); ?> Dr. Sophia Chachula, ND. All rights reserved.</div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>

</html>