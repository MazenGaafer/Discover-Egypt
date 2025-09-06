<?php include('./inc/header.php'); ?>
<?php include('./inc/navbar.php'); ?>
<?php include('./inc/home.php'); ?>
<?php include('destinations.php'); ?>
<div class="container">
    <?php $id = $_GET['id'] ?? 0; ?>
    <?php if (isset($destinations[$id])) : ?>
    <div class="row">
        <div class="col-md-12">
            <h2><?php echo $destinations[$id]['title']; ?></h2>
            <img src="<?php echo $destinations[$id]['img']; ?>" class="img-fluid" alt="<?php echo $destinations[$id]['title']; ?>">
            <p><?php echo $destinations[$id]['desc']; ?></p>
        </div>
        </div>
    <?php else : ?>
    <div class="row">
        <div class="col-md-12">
            <h2>Destination Not Found</h2>
            <p>Sorry, the destination you are looking for does not exist.</p>
        </div>
        </div>
    <?php endif; ?>
</div>