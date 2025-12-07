
    <?php 
    use App\ViewModels\ArticlesViewModel;
    /** @var ArticlesViewModel $vm */

    foreach ($vm->articles as $article){ ?>
       <?php require __DIR__ . "/../partials/article.php" ?>
  <?php  } ?>
