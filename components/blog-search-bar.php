<?php
/**
 * Blog search input. Standalone; can be placed anywhere.
 * Prop: $query (string) — current query (for pre-fill).
 */
$query = $query ?? '';
?>
<form role="search" class="tk-blog-search" action="<?= tksr_attr(tksr_blog_search_url()) ?>" method="get">
    <label for="tk-blog-search-input" class="tk-sr-only">Zoek in de blog</label>
    <div class="tk-blog-search__wrap">
        <i class="fa-solid fa-magnifying-glass tk-blog-search__icon" aria-hidden="true"></i>
        <input type="search"
               id="tk-blog-search-input"
               name="q"
               class="tk-blog-search__input"
               placeholder="Zoek naar een onderwerp — bijvoorbeeld 'paspoort' of 'aanvraag'"
               value="<?= tksr_attr($query) ?>"
               autocomplete="off"
               minlength="2">
        <button type="submit" class="tk-btn tk-btn--primary tk-blog-search__submit">
            <span>Zoeken</span>
        </button>
    </div>
</form>
