<article class="card">
    <a class="card-image-link" href="/articles/{$article.id}">
        <img class="card-image" src="{$article.image|escape}" alt="{$article.title|escape}" loading="lazy">
    </a>
    <div class="card-body">
        <div class="meta">{$article.published_at|escape} · {$article.views} просмотров</div>
        <h3><a href="/articles/{$article.id}">{$article.title|escape}</a></h3>
        <p>{$article.description|escape}</p>
        <a class="read-more" href="/articles/{$article.id}">Читать →</a>
    </div>
</article>
