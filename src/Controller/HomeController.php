<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\CategoryRepository;
use Smarty\Smarty;

final class HomeController
{
    public function __construct(
        private readonly CategoryRepository $categories,
        private readonly Smarty $smarty
    ) {
    }

    public function index(): void
    {
        $this->smarty->assign('title', 'Главная — Блог');
        $this->smarty->assign('categories', $this->categories->findWithLatestArticles());
        $this->smarty->display('home.tpl');
    }
}
