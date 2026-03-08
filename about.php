<?php ?>

<?php include './partials/menu.php'; ?>

<?php include './partials/header.php'; ?>




<main>
    <div class="container">
        <?php include './partials/about.php'; ?>
        <?php if (!empty($aboutSections['about'])): ?>
            <section class="about-section">
                <aside class="about-image">
                    <img src="<?php echo $aboutSections['about']['image']; ?>" alt="">
                </aside>
                <article class="about-info">
                    <h2 class="section-title"><?php echo $aboutSections['about']['title']; ?></h2>
                    <div class="about-info-data">
                        <p>
                            <?php echo $aboutSections['about']['fullText']; ?>
                        </p>
                    </div>
                </article>
            </section>
        <?php endif; ?>
        <?php if (!empty($aboutSections['preparation'])): ?>
            <section class="about-section" id="preparation">
                <article class="about-info">
                    <h2 class="section-title"> <?php echo $aboutSections['preparation']['title']; ?></h2>
                    <div class="about-info-data">
                        <p>
                            <?php echo $aboutSections['preparation']['fullText']; ?>
                        </p>
                    </div>
                </article>
                <aside class="about-image">
                    <img src=" <?php echo $aboutSections['preparation']['image']; ?>" alt="">
                </aside>
            </section>
        <?php endif; ?>
        <?php if (!empty($aboutSections['quality'])): ?>
            <section class="about-section" id="quality">
                <aside class="about-image">
                    <img src=" <?php echo $aboutSections['quality']['image']; ?>" alt="">
                </aside>
                <article class="about-info">
                    <h2 class="section-title"> <?php echo $aboutSections['quality']['title']; ?></h2>
                    <div class="about-info-data">
                        <p>
                            <?php echo $aboutSections['quality']['fullText']; ?>
                        </p>
                    </div>
                </article>
            </section>
        <?php endif; ?>
        <?php if (!empty($aboutSections['fresh'])): ?>
            <section class="about-section" id="fresh">
                <article class="about-info">
                    <div class="about-info-data">
                        <h2 class="section-title"> <?php echo $aboutSections['fresh']['title']; ?></h2>
                        <div class="about-info-data">
                            <p>
                                <?php echo $aboutSections['fresh']['fullText']; ?>
                            </p>

                        </div>
                    </div>
                </article>
                <aside class="about-image">
                    <img src=" <?php echo $aboutSections['fresh']['image']; ?>" alt="">
                </aside>
            </section>
        <?php endif; ?>
    </div>
</main>

<?php include './partials/social.php'; ?>

<?php include './partials/footer.php'; ?>