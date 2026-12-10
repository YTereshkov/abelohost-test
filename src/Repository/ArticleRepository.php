<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;

final class ArticleRepository
{
    private const SORTING = [
        'date_desc' => 'a.published_at DESC, a.id DESC',
        'date_asc' => 'a.published_at ASC, a.id ASC',
        'views_desc' => 'a.views DESC, a.id DESC',
        'views_asc' => 'a.views ASC, a.id ASC',
    ];

    public function __construct(private readonly PDO $pdo)
    {
    }

    public static function allowedSorts(): array
    {
        return array_keys(self::SORTING);
    }

    public function countByCategory(int $categoryId): int
    {
        $statement = $this->pdo->prepare(
            'SELECT COUNT(*) FROM article_category WHERE category_id = :category_id'
        );
        $statement->execute(['category_id' => $categoryId]);

        return (int) $statement->fetchColumn();
    }

    public function findByCategory(int $categoryId, string $sort, int $limit, int $offset): array
    {
        if (!isset(self::SORTING[$sort])) {
            throw new \InvalidArgumentException('Неизвестный тип сортировки');
        }

        $sql = 'SELECT a.id, a.title, a.description, a.image, a.published_at, a.views
                FROM articles a
                JOIN article_category ac ON ac.article_id = a.id
                WHERE ac.category_id = :category_id
                ORDER BY ' . self::SORTING[$sort] . '
                LIMIT :limit OFFSET :offset';

        $statement = $this->pdo->prepare($sql);
        $statement->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, title, description, image, body, published_at, views
             FROM articles WHERE id = :id'
        );
        $statement->execute(['id' => $id]);

        return $statement->fetch() ?: null;
    }

    public function incrementViews(int $id): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE articles SET views = views + 1 WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
    }

    public function findCategories(int $articleId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT c.id, c.name FROM categories c
             JOIN article_category ac ON ac.category_id = c.id
             WHERE ac.article_id = :article_id ORDER BY c.name'
        );
        $statement->execute(['article_id' => $articleId]);

        return $statement->fetchAll();
    }

    public function findSimilar(int $articleId): array
    {
        $sql = 'SELECT a.id, a.title, a.description, a.image,
                       a.published_at, a.views
                FROM articles a
                JOIN article_category ac ON ac.article_id = a.id
                WHERE ac.category_id IN (
                    SELECT category_id
                    FROM article_category
                    WHERE article_id = :article_id
                )
                AND a.id != :excluded_id
                GROUP BY a.id
                ORDER BY a.published_at DESC, a.id DESC
                LIMIT 3';

        $statement = $this->pdo->prepare($sql);
        $statement->execute([
            'article_id' => $articleId,
            'excluded_id' => $articleId,
        ]);

        return $statement->fetchAll();
    }
}
