<?php
$account_page_link = get_field('account_page_link', 'options');
$contact_page_link = get_field('contact_page_link', 'options');
$documentation_link = get_field('documentation_link', 'options');
$demo_page_link = get_field('demo_page_link', 'options');
$demo_search_bar_page_link = get_field('demo_search_bar_page_link', 'options');

$privacy_link = get_field('privacy_link', 'options');
$terms_link = get_field('terms_link', 'options');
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
                            <a href="<?php echo $demo_page_link ?>">Search Page Demo</a>
                        </li>
                        <li>
                            <a href="<?php echo $demo_search_bar_page_link ?>">Search Bar Demo</a>
                        </li>
                        <li>
                            <a href="<?php echo $documentation_link ?>">Documentation</a>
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