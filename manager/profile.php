<?php
$page_title = ucfirst(str_replace('.php', '', basename(__FILE__)));
require_once 'header.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-0"><?php echo $page_title; ?></h1>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <p class="text-muted">This page is under development.</p>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
