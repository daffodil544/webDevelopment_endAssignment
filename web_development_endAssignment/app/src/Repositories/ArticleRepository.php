<?php

namespace App\Repositories;

use App\Framework\Repository;
use App\Models\ArticleModel;
use App\Repositories\IArticleRepository;
use PDO;

class ArticleRepository extends Repository implements IArticleRepository
{
    public function getAll(): array
    {
        $sql = "SELECT id, title, content, author, datetime  FROM article";
       $result = $this->db->query($sql);

        return $result->fetchAll(PDO::FETCH_CLASS, ArticleModel::class);
    }
}