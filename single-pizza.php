
<?php ?>
<?php include './partials/menu.php'; ?>

<?php include './partials/header.php'; ?>

<main>
    <div class="container">
        <section class="single-pizza">
            <?php include './partials/pizzas.php'; ?>
            <?php
//get id
            $id = $_GET['id'] ?? null;
//check id
            if ($id !== null && array_key_exists($id, $pizzas)) {
                $pizza = $pizzas[$id];
            } else {
                echo '<p>Pizza not found.</p>';
                exit;
            }
            ?>
            <aside class="pizza-image">
                <img src='img/pizzas/<?php echo $pizza['image']; ?>'>
            </aside>
            <article class="pizza-detail">
                <h1 class="pizza-title"><?php echo $pizza['name'] ?></h1>
                <p class="pizza-description">
                    <?php echo $pizza['fullText'] ?>                   
                </p>
                <div class="price">
                    <?php foreach ($pizza['size'] as $size => $value): ?>
                    <p><b>Size:</b><span class="size"> <?php echo $size ?> (<?php echo $value['radius']; ?> cm)</span> : <b class="price"><?php echo $value['price'];?></b> &euro;</p>
                   <?php endforeach; ?>
                </div>
                <p><b>Preparation time</b>: <span class="preparation-time"><?php echo $pizza['preparationTime']; ?></span> min</p>
                <p><b>Customer rate</b>: <span class="rate"><?php echo $pizza['rating']; ?></span> <span class="fa fa-star"></span></p>

            </article>
        </section>
    </div>
</main>

<?php include './partials/social.php'; ?>

<?php include './partials/footer.php'; ?>