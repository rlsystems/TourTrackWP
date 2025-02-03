<?php

$account_page_link = get_field('account_page_link', 'options');
$pricing_page_link = get_field('pricing_page_link', 'options');
$contact_page_link = get_field('contact_page_link', 'options');
$development_page_link = get_field('development_page_link', 'options');
$documentation_link = get_field('documentation_link', 'options');
$documentation_api_link = get_field('documentation_api_link', 'options');
$documentation_razor_link = get_field('documentation_razor_link', 'options');
$documentation_react_link = get_field('documentation_react_link', 'options');
$documentation_vue_link = get_field('documentation_vue_link', 'options');

$release_notes_link = get_field('release_notes_link', 'options');
$privacy_link = get_field('privacy_link', 'options');
$terms_link = get_field('terms_link', 'options');
$blog_link = get_field('blog_link', 'options');
$logo_white = get_field('logo_white', 'options');
$footer_caption = get_field('footer_caption', 'options');

?>


<!-- Footer -->
<footer class="footer">
    <div class="footer__content">
        <div class="footer__content__top">

            <div class="footer__content__top__brand">
                <a href="<?php echo get_home_url(); ?>" class="footer__content__top__brand__image">
                    <img src="<?php echo $logo_white['url'] ?>" alt="asp nano" />
                </a>
                <div class="footer__content__top__brand__caption">
                    <?php echo $footer_caption; ?>
                </div>
            </div>
            <div class="footer__content__top__menus">
           
                <div class="footer-menu">
                    <div class="footer-menu__heading">
                        Resources
                    </div>
                    <ul>
                        <li>
                            <a href="<?php echo $pricing_page_link ?>">Pricing & FAQ</a>
                        </li>
                        <li>
                            <a href="mailto:info@aspnano.com">info@aspnano.com</a>
                        </li>
                        <li>
                            <a href="<?php echo $contact_page_link ?>">Send Message</a>
                        </li>

                    </ul>
                </div>
            </div>
        </div>
        <div class="footer__content__bottom">
            <div class="footer__content__bottom__copyright">
                © <?php echo date('Y'); ?> Tour Track
            </div>
            <div class="footer__content__bottom__links">
                <a href="<?php echo $privacy_link ?>">Privacy</a>
                <a href="<?php echo $terms_link ?>">Terms & Agreements</a>
            </div>
        </div>
    </div>

</footer>
<?php wp_footer(); ?>

</body>


</html>