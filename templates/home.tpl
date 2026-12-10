{include file='partials/header.tpl'}

<section class="intro">
    <span class="eyebrow">НАШ БЛОГ</span>
    <h1>Разбираемся в веб-разработке</h1>
    <p>Практические заметки о PHP, базах данных, Docker и архитектуре приложений.</p>
</section>

{if $categories|@count == 0}
    <p class="empty">Пока нет опубликованных статей. Заполните базу тестовыми данными.</p>
{/if}

{foreach $categories as $category}
    <section class="category-section">
        <div class="section-heading">
            <div>
                <h2>{$category.name|escape}</h2>
                <p>{$category.description|escape}</p>
            </div>
            <a class="all-link" href="/categories/{$category.id}">Все статьи →</a>
        </div>
        <div class="cards">
            {foreach $category.articles as $article}
                {include file='partials/article-card.tpl' article=$article}
            {/foreach}
        </div>
    </section>
{/foreach}

{include file='partials/footer.tpl'}
