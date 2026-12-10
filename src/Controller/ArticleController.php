<?php

declare(strict_types=1);

namespace App\Controller;

use App\NotFoundException;
use App\Repository\ArticleRepository;
use Smarty\Smarty;

final class ArticleController
{
    public function __construct(private readonly ArticleRepository $articles, private readonly Smarty $smarty)
    {
    }

    public function show(string $rawId): void
    {
        $id = filter_var($rawId, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        if ($id === false) {
            throw new NotFoundException('Статья не найдена');
        }

        $this->articles->incrementViews($id);
        $article = $this->articles->findById($id);
        if ($article === null) {
            throw new NotFoundException('Статья не найдена');
        }

        $categories = $this->articles->findCategories($id);
        $similar = $this->articles->findSimilar($id);

        $this->smarty->assign('title', $article['title'] . ' — Блог');
        $this->smarty->assign('article', $article);
        $this->smarty->assign('categories', $categories);
        $this->smarty->assign('similar', $similar);
        $this->smarty->display('article.tpl');
    }
}
