<?php

namespace App\Services;

use App\Services\IArticleService;
use App\Models\ArticleModel;
use App\Repositories\IArticleRepository;

class ArticleService implements IArticleService{
      private IArticleRepository $repo;

    public function __construct(IArticleRepository $repo)
    {
        $this->repo = $repo;
    }

    public function getAll(): array{
        return $this->repo->getAll();
    }
     public function create(ArticleModel $article): void
    {
        // TODO: implement create logic
    }

    public function get(int $id): ?ArticleModel
    {
        // TODO: implement get logic
        return null;
    }

    public function update(ArticleModel $article): void
    {
        // TODO: implement update logic
    }

    public function delete(int $id): void
    {
        // TODO: implement delete logic
    }
}