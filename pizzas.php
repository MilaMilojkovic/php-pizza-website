<?php



?>

<?php include './partials/menu.php'; ?>

<?php include './partials/header.php'; ?>

<main>
    <?php include './partials/pizzas.php';?>
    <div class="container">
       <section class="pizzas">
           <?php foreach ($pizzas as $id => $pizza): ?> 
           <article class="pizza-item">
                <a href="/single-pizza.php?id=<?php echo $id; ?>">
                    <img src="img/pizzas/<?php echo $pizza['image']; ?>" alt="">
                </a>
                <span class="favorite fa <?php echo $pizza['favorite'] ? 'fa-heart' : 'fa-heart-o'; ?>"></span>
                <div class="pizza-item-info">
                    <h3 class="pizza-item-title"><?php echo $pizza['name'] ?></h3>
                    <div class="pizza-item-info-detail">
                        <p>
                         <span class="icon fa fa-clock-o"></span>
                            <span><?php echo $pizza['preparationTime']; ?></span>
                        </p>
                        <p>
                            <span class="icon fa fa-star"></span>
                            <span><?php echo $pizza['rating']; ?></span>
                        </p>
                    </div>
                </div>
            </article>
           <?php endforeach; ?>
        </section>
        
    </div>
</main>

<?php include './partials/social.php'; ?>
<?php include './partials/footer.php'; ?>