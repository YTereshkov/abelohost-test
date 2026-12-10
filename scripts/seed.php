<?php

declare(strict_types=1);

use App\Database;

require __DIR__ . '/../vendor/autoload.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Запускать только из командной строки');
}

$categories = [
    [
        'name' => 'PHP',
        'description' => 'Синтаксис, возможности языка и разработка на сервере.',
        'image' => '/images/php.svg',
        'articles' => [
            'Типизация в PHP 8.3', 'Обработка ошибок и исключений',
            'Как работает Composer', 'Пространства имён и автозагрузка',
            'Пишем простой маршрутизатор', 'Функции для работы с массивами',
        ],
    ],
    [
        'name' => 'MySQL',
        'description' => 'Запросы, таблицы и эффективная работа с данными.',
        'image' => '/images/mysql.svg',
        'articles' => [
            'Как выбрать первичный ключ', 'Понимаем JOIN на примерах',
            'Индексы в базе данных', 'SQL для постраничного вывода',
            'Как работает транзакция', 'Разбираемся с EXPLAIN',
        ],
    ],
    [
        'name' => 'Docker',
        'description' => 'Контейнеры и воспроизводимое окружение разработчика.',
        'image' => '/images/docker.svg',
        'articles' => [
            'Первое знакомство с Docker', 'Зачем нужен Docker Compose',
            'Разница между image и container', 'Работа с Docker volumes',
            'Dockerfile для PHP и Apache', 'Как устроены сети контейнеров',
        ],
    ],
    [
        'name' => 'JavaScript',
        'description' => 'Поведение интерфейсов, события и работа с браузером.',
        'image' => '/images/js.svg',
        'articles' => [
            'События в браузере', 'Fetch API без библиотек',
            'Различия let и const', 'Как работает DOM',
            'Формы и клиентская валидация', 'Асинхронный код и Promise',
        ],
    ],
    [
        'name' => 'Архитектура',
        'description' => 'Простая и понятная организация веб-приложений.',
        'image' => '/images/architecture.svg',
        'articles' => [
            'Зачем разделять логику и шаблоны', 'Что делает контроллер',
            'Репозиторий без ORM', 'Зависимости через конструктор',
            'Почему важен единый вход', 'Когда нужен отдельный сервис',
        ],
    ],
    [
        'name' => 'Безопасность',
        'description' => 'Практические меры защиты веб-приложений.',
        'image' => '/images/security.svg',
        'articles' => [
            'Зачем экранировать HTML', 'Подготовленные SQL-запросы',
            'Валидация входных данных', 'Какие файлы нельзя публиковать',
            'Статусы ошибок HTTP', 'Секреты и переменные окружения',
        ],
    ],
];

try {
    $pdo = Database::connect(require __DIR__ . '/../config/database.php');
    $pdo->beginTransaction();

    $insertCategory = $pdo->prepare(
        'INSERT INTO categories (id, name, description) VALUES (:id, :name, :description)
         ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description)'
    );
    $insertArticle = $pdo->prepare(
        'INSERT IGNORE INTO articles (id, title, description, image, body, published_at)
         VALUES (:id, :title, :description, :image, :body, :published_at)'
    );
    $insertLink = $pdo->prepare(
        'INSERT IGNORE INTO article_category (article_id, category_id)
         VALUES (:article_id, :category_id)'
    );
    $deleteLinks = $pdo->prepare(
        'DELETE FROM article_category WHERE article_id = :article_id'
    );

    foreach ($categories as $index => $category) {
        $insertCategory->execute([
            'id' => $index + 1,
            'name' => $category['name'],
            'description' => $category['description'],
        ]);
    }

    $articleId = 0;
    $topicsCount = count($categories);
    foreach ($categories as $index => $category) {
        foreach ($category['articles'] as $position => $title) {
            ++$articleId;
            $description = 'Разбираем тему «' . $title . '» на примере небольшого веб-приложения.';
            $body = $title . "\n\n" .
                'Когда мы разрабатываем блог на чистом PHP, важно понимать не только ' .
                'синтаксис, но и причины выбранного решения. На небольшом проекте ' .
                'проще увидеть, как отдельные компоненты взаимодействуют друг с другом.' . "\n\n" .
                'Начинаем с понятного примера, затем разделяем обязанности между ' .
                'контроллером, репозиторием и шаблоном. Данные храним в MySQL, ' .
                'а входные параметры проверяем перед использованием.' . "\n\n" .
                'Такой подход помогает избегать дублирования кода и объяснять ' .
                'архитектуру на техническом собеседовании.';

            $daysAgo = 3 + $articleId * 2;
            $publishedAt = (new DateTimeImmutable('2026-12-10 12:00:00'))
                ->modify('-' . $daysAgo . ' days')
                ->format('Y-m-d H:i:s');

            $insertArticle->execute([
                'id' => $articleId,
                'title' => $title,
                'description' => $description,
                'image' => $category['image'],
                'body' => $body,
                'published_at' => $publishedAt,
            ]);
            $deleteLinks->execute(['article_id' => $articleId]);
            $insertLink->execute([
                'article_id' => $articleId,
                'category_id' => $index + 1,
            ]);

            // Some articles also belong to a second category
            if ($position % 3 === 0) {
                $otherCategoryId = $index + 2;
                if ($otherCategoryId > $topicsCount) {
                    $otherCategoryId = 1;
                }

                $insertLink->execute([
                    'article_id' => $articleId,
                    'category_id' => $otherCategoryId,
                ]);
            }
        }
    }

    $pdo->commit();
    echo "Сидинг завершён: 6 категорий, 36 статей. Сидер рассчитан на отдельную тестовую БД.\n";
} catch (Throwable $exception) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, "Ошибка сидинга: {$exception->getMessage()}\n");
    exit(1);
}
