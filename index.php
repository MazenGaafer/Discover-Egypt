<?php include('./inc/header.php'); ?>
<?php include('./inc/navbar.php'); ?>
<?php include('./inc/home.php'); ?>
<?php include('./inc/slide.php'); ?>
<?php include('destinations.php'); ?>
<div class="container mt-4">
    <div class="row">
        <?php foreach ($destinations as $key => $card) : ?>
        <div class="col-md-4 mb-4">
        <div class="card" style="width: 18rem;">
            <img src="<?php echo $card['img']; ?>" class="card-img-top" alt="...">
            <div class="card-body">
                <h5 class="card-title"><?php echo $card['title']; ?></h5>
                <p class="card-text"><?php echo $card['desc']; ?></p>
                <a href="details.php?id=<?php echo $key; ?>" class="btn btn-primary">Details</a>
            </div>
        </div>
        </div>
        <?php endforeach; ?>
        </div>
    </div>
</div>
<?php include('./inc/footer.php'); ?>