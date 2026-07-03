<?php
/**
 * Social share buttons.
 * Props: $url (share URL), $title (share title).
 */
$url   = $url   ?? tksr_current_url();
$title = $title ?? '';

$encTitle = rawurlencode($title);
$encUrl   = rawurlencode($url);
?>
<div class="tk-blog-share" role="group" aria-label="Deel dit artikel">
    <span class="tk-blog-share__label">Deel:</span>
    <a href="https://api.whatsapp.com/send?text=<?= tksr_attr($encTitle . '%20' . $encUrl) ?>"
       target="_blank" rel="noopener noreferrer"
       class="tk-blog-share__btn tk-blog-share__btn--whatsapp"
       aria-label="Deel op WhatsApp">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
    </a>
    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= tksr_attr($encUrl) ?>"
       target="_blank" rel="noopener noreferrer"
       class="tk-blog-share__btn tk-blog-share__btn--facebook"
       aria-label="Deel op Facebook">
        <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
    </a>
    <a href="https://twitter.com/intent/tweet?text=<?= tksr_attr($encTitle) ?>&url=<?= tksr_attr($encUrl) ?>"
       target="_blank" rel="noopener noreferrer"
       class="tk-blog-share__btn tk-blog-share__btn--x"
       aria-label="Deel op X (Twitter)">
        <i class="fa-brands fa-x-twitter" aria-hidden="true"></i>
    </a>
    <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= tksr_attr($encUrl) ?>"
       target="_blank" rel="noopener noreferrer"
       class="tk-blog-share__btn tk-blog-share__btn--linkedin"
       aria-label="Deel op LinkedIn">
        <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
    </a>
    <a href="mailto:?subject=<?= tksr_attr($encTitle) ?>&body=<?= tksr_attr($encUrl) ?>"
       class="tk-blog-share__btn tk-blog-share__btn--email"
       aria-label="Deel per e-mail">
        <i class="fa-solid fa-envelope" aria-hidden="true"></i>
    </a>
</div>
