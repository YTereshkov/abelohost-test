{include file='partials/header.tpl'}

<nav class="breadcrumbs"><a href="/">Главная</a> / Статья</nav>
<article class="article-page">
    <span class="eyebrow">СТАТЬЯ</span>
    <h1>{$article.title|escape}</h1>
    <p class="lead">{$article.description|escape}</p>
    <div class="meta">Опубликовано: {$article.published_at|escape} · Просмотров: {$article.views}</div>
    <img class="hero-image" src="{$article.image|escape}" alt="{$article.title|escape}">
    <div class="article-text">{$article.body|escape}</div>

    <div class="tags">
        <strong>Категории:</strong>
        {foreach $categories as $category}
            <a href="/categories/{$category.id}">{$category.name|escape}</a>
        {/foreach}
    </div>
</article>

{if $similar|@count > 0}
    <section class="category-section">
        <div class="section-heading"><h2>Похожие статьи</h2></div>
        <div class="cards">
            {foreach $similar as $article}
                {include file='partials/article-card.tpl' article=$article}
            {/foreach}
        </div>
    </section>
{/if}

{include file='partials/footer.tpl'}
