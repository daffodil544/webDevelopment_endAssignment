<?php
use App\Models\ArticleModel;
/** @var ArticleModel $article */
?>

<div class="card mb-4">
    <div class="card-body">
        <h2 class="card-title">
        <a href="/articles/ <?=$article->id; ?>" class="text-decoration-none">
            <?php echo htmlspecialchars($article->title); ?>
        </a>
        </h2>
        <p class="text-muted mb-2">
            By <strong><?php echo htmlspecialchars($article->author);?></strong>
            <span class="mx-2">&middot;</span>
            <small><?php echo htmlspecialchars($article->datetime); ?> </small>
        </p>
        <hr>
        <div class="card-text article-content">
         <?php echo nl2br(htmlspecialchars($article->content)); ?>
        </div>
</div>

<div class="card-footer d-flex justify-content-between align-items-center">
<small class="text-muted">Article ID: <?=$article->id; ?></small>
<div>
    <a href="/articles/update/<?=$article->id;?>" class="btn btn-sm btn-outline-primary">Edit</a>
    <form method="POST" action="/articles/delete/<?=$article->id; ?>" class="d-inline ms-2" onsubmit="return confirm('Are you sure you want to delete this article?');"><button type="submit" class="btn btn-sm btn-outline-danger">Delete</button></form>
</div>
</div>
</div>