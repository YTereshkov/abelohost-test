<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;

final class CategoryRepository
{
    public function __construct(private readonly PDO $pdo) {}

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, name, description FROM categories WHERE id = :id'
        );
        $statement->execute(['id' => $id]);

        return $statement->fetch() ?: null;
    }

    public function findWithLatestArticles(): array
    {
        $sql = <<<'SQL'
            SELECT category_id, category_name, category_description,
                   article_id, article_title, article_description,
                   article_image, article_published_at, article_views
            FROM (
                SELECT c.id AS category_id,
                       c.name AS category_name,
                       c.description AS category_description,
                       a.id AS article_id,
                       a.title AS article_title,
                       a.description AS article_description,
                       a.image AS article_image,
                       a.published_at AS article_published_at,
                       a.views AS article_views,
                       ROW_NUMBER() OVER (
                           PARTITION BY c.id
                           ORDER BY a.published_at DESC, a.id DESC
                       ) AS position_in_category
                FROM categories c
                JOIN article_category ac ON ac.category_id = c.id
                JOIN articles a ON a.id = ac.article_id
            ) ranked
            WHERE position_in_category <= 3
            ORDER BY category_name ASC, category_id ASC,
                     article_published_at DESC, article_id DESC
            SQL;

        $rows = $this->pdo->query($sql)->fetchAll();
        $categories = [];

        foreach ($rows as $row) {
            $id = (int) $row['category_id'];

            if (!isset($categories[$id])) {
                $categories[$id] = [
                    'id' => $id,
                    'name' => $row['category_name'],
                    'description' => $row['category_description'],
                    'articles' => [],
                ];
            }

            $categories[$id]['articles'][] = [
                'id' => (int) $row['article_id'],
                'title' => $row['article_title'],
                'description' => $row['article_description'],
                'image' => $row['article_image'],
                'published_at' => $row['article_published_at'],
                'views' => (int) $row['article_views'],
            ];
        }

        return array_values($categories);
    }
}
