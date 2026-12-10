{include file='partials/header.tpl'}

<nav class="breadcrumbs"><a href="/">Главная</a> / {$category.name|escape}</nav>
<section class="intro intro-small">
    <span class="eyebrow">КАТЕГОРИЯ</span>
    <h1>{$category.name|escape}</h1>
    <p>{$category.description|escape}</p>
</section>

<div class="toolbar">
    <span>Всего статей: <strong>{$total}</strong></span>
    <div class="sort-links">
        Сортировка:
        <a href="?sort=date_desc" class="{if $sort == 'date_desc'}selected{/if}">Новые</a>
        <a href="?sort=date_asc" class="{if $sort == 'date_asc'}selected{/if}">Старые</a>
        <a href="?sort=views_desc" class="{if $sort == 'views_desc'}selected{/if}">Популярные</a>
        <a href="?sort=views_asc" class="{if $sort == 'views_asc'}selected{/if}">Меньше просмотров</a>
    </div>
</div>

{if $articles|@count == 0}
    <p class="empty">В этой категории пока нет статей.</p>
{else}
    <div class="cards">
        {foreach $articles as $article}
            {include file='partials/article-card.tpl' article=$article}
        {/foreach}
    </div>
{/if}

{if $pages > 1}
<nav class="pagination" aria-label="Страницы категории">
    {for $number=1 to $pages}
        {if $number == $page}
            <span class="current" aria-current="page">{$number}</span>
        {else}
            <a href="/categories/{$category.id}?sort={$sort|escape:'url'}&amp;page={$number}">{$number}</a>
        {/if}
    {/for}
</nav>
{/if}

{include file='partials/footer.tpl'}
