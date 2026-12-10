<?php

declare(strict_types=1);

namespace App\Controller;

use App\NotFoundException;
use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;
use Smarty\Smarty;

final class CategoryController
{
    private const PER_PAGE = 6;

    public function __construct(
        private readonly CategoryRepository $categories,
        private readonly ArticleRepository $articles,
        private readonly Smarty $smarty
    ) {
    }

    public function show(string $rawId): void
    {
        $id = filter_var($rawId, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        if ($id === false) {
            throw new NotFoundException('Категория не найдена');
        }

        $category = $this->categories->findById($id);
        if ($category === null) {
            throw new NotFoundException('Категория не найдена');
        }

        $rawPage = $_GET['page'] ?? '1';
        if (!is_string($rawPage) || !preg_match('/^[1-9][0-9]{0,5}$/D', $rawPage)) {
            throw new \InvalidArgumentException('Параметр page должен быть положительным числом');
        }
        $page = (int) $rawPage;

        $sort = $_GET['sort'] ?? 'date_desc';
        if (!is_string($sort) || !in_array($sort, ArticleRepository::allowedSorts(), true)) {
            throw new \InvalidArgumentException('Неизвестная сортировка');
        }

        $total = $this->articles->countByCategory($id);
        $pages = (int) ceil($total / self::PER_PAGE);
        if ($pages === 0) {
            $pages = 1;
        }
        if ($page > $pages) {
            throw new NotFoundException('Такой страницы нет');
        }

        $items = $this->articles->findByCategory(
            $id,
            $sort,
            self::PER_PAGE,
            ($page - 1) * self::PER_PAGE
        );

        $this->smarty->assign('title', $category['name'] . ' — Блог');
        $this->smarty->assign('category', $category);
        $this->smarty->assign('articles', $items);
        $this->smarty->assign('sort', $sort);
        $this->smarty->assign('page', $page);
        $this->smarty->assign('pages', $pages);
        $this->smarty->assign('total', $total);
        $this->smarty->display('category.tpl');
    }
}
