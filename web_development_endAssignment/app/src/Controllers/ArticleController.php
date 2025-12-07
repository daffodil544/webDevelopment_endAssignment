<?php
namespace App\Controllers;
use App\Services\IArticleService;
use App\Services\ArticleService;
use App\Repositories\ArticleRepository;
use App\ViewModels\ArticlesViewModel;
class ArticleController{
   private IArticleService $articleService;
    public function __construct()
    {
        $repo = new ArticleRepository();
        $this->articleService=new ArticleService($repo);
    }
    public function index(){
       $articles = $this->articleService->getAll();
    //    var_dump($articles);
      $vm  = new ArticlesViewModel($articles);
       require(__DIR__ . '/../Views/articles/index.php');
    }
}