{include file='partials/header.tpl'}

<section class="error-page">
    <span class="error-code">{$status}</span>
    <h1>{$message|escape}</h1>
    <p>Вернитесь на главную страницу или попробуйте другой адрес.</p>
    <a class="button" href="/">На главную</a>
</section>

{include file='partials/footer.tpl'}
