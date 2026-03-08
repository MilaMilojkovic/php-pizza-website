<?php ?>

<?php include './partials/menu.php'; ?>

<?php include './partials/header.php'; ?>

<main>
    <?php include './partials/slider.php'; ?>
    <div class="container">
        <?php if(!empty($slider)):?>
        <section class="hero-section">
            <div class="hero-slider owl-carousel">
                <?php foreach ($slider as $slide): ?>
                    <!--Item start-->
                    <div class="hero-item">
                        <img src="<?php echo $slide['image']; ?>" alt="">
                        <div class="caption">
                            <h2><?php echo $slide['title']; ?></h2>
                            <p>
                                <?php echo $slide['sliderDesc']; ?>
                            </p>
                            <a class="btn" href="<?php echo $slide['link']; ?>">Read More</a>
                        </div>
                    </div><!--Item end-->
                <?php endforeach; ?>

            </div><!--.hero-slider end-->
        </section><!--.hero-section end-->
        <?php endif;?>

        <?php include './partials/homepage.php'; ?>
        <?php if(!empty($homepageAbout)): ?>
        <section class="about-section">
            <aside class="about-image">
                <img src="<?php echo $homepageAbout["image"]; ?>" alt="">
            </aside>
            <article class="about-info">
                <h2><?php echo $homepageAbout["title"]; ?></h2>
                <p>
                    <?php echo $homepageAbout["aboutDesc"]; ?>
                </p>
                <a href="<?php echo $homepageAbout["link"]; ?>" class="btn">Read More</a>
            </article>
        </section>
        <?php endif; ?>


    </div>
</main>

<?php include './partials/social.php'; ?>

<?php include './partials/footer.php'; ?>