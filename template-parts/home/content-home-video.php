<?php
$video_link = get_field('video_link');
$video_title = get_field('video_title');
$video_snippet = get_field('video_snippet');



?>

<!-- Services -->
<!-- Hero Section -->
<section class="home-video">

    <div class="home-video__content">

        <div class="home-video__content__main">
            <div class="home-video__content__main__video">
                <iframe src="<?php echo $video_link ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>


            </div>
            <!-- Wrapper -->
            <div class="home-video__content__main__wrapper">
                <!-- Title -->

                <!-- Subtitle -->
                <div class="subtext-tertiary">
                    <?php echo removePtags($video_snippet); ?>
                </div>

                <h2 class="title-quartenary gradient-text">
                    <?php echo $video_title; ?>
                </h2>
            </div>

        </div>



    </div>

</section>