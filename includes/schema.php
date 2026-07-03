<?php
declare(strict_types=1);

/**
 * TravelKit SR — JSON-LD builders.
 * Compose per page: tksr_schema_add(tksr_schema_*());
 * Emit inside <head> or before </body> via tksr_render_schema().
 */

$GLOBALS['tksr_schema_graph'] = [];

function tksr_schema_add(array $node): void {
    $GLOBALS['tksr_schema_graph'][] = $node;
}

function tksr_schema_organization(): array {
    return [
        '@type'         => 'Organization',
        '@id'           => TKSR_SITE_URL . '/#organization',
        'name'          => TKSR_LEGAL_NAME,
        'alternateName' => TKSR_SITE_NAME,
        'url'           => TKSR_SITE_URL,
        'logo'          => [
            '@type'  => 'ImageObject',
            'url'    => TKSR_SITE_URL . TKSR_LOGO,
            'width'  => 512,
            'height' => 512,
        ],
        'contactPoint' => [
            '@type'             => 'ContactPoint',
            'contactType'       => 'customer service',
            'email'             => TKSR_EMAIL,
            'availableLanguage' => ['Dutch', 'nl'],
            'areaServed'        => 'NL',
        ],
    ];
}

function tksr_schema_website(): array {
    return [
        '@type'      => 'WebSite',
        '@id'        => TKSR_SITE_URL . '/#website',
        'url'        => TKSR_SITE_URL,
        'name'       => TKSR_SITE_NAME,
        'publisher'  => ['@id' => TKSR_SITE_URL . '/#organization'],
        'inLanguage' => 'nl-NL',
    ];
}

function tksr_schema_service(string $name, string $description, int|float $price = TKSR_PRICE): array {
    return [
        '@type'       => 'Service',
        '@id'         => TKSR_SITE_URL . '/#service',
        'name'        => $name,
        'serviceType' => 'Suriname Entry Fee aanvraag',
        'description' => $description,
        'provider'    => ['@id' => TKSR_SITE_URL . '/#organization'],
        'areaServed'  => ['@type' => 'Country', 'name' => 'Netherlands'],
        'availableChannel' => [
            '@type'             => 'ServiceChannel',
            'serviceUrl'        => TKSR_SITE_URL,
            'availableLanguage' => 'nl-NL',
        ],
        'offers' => [
            '@type'         => 'Offer',
            'price'         => (string)$price,
            'priceCurrency' => TKSR_CURRENCY,
            'url'           => TKSR_SITE_URL,
            'availability'  => 'https://schema.org/InStock',
        ],
    ];
}

function tksr_schema_breadcrumb(array $items): array {
    $list = [];
    $pos  = 1;
    foreach ($items as $item) {
        $node = [
            '@type'    => 'ListItem',
            'position' => $pos++,
            'name'     => $item['name'],
        ];
        if (!empty($item['url'])) $node['item'] = $item['url'];
        $list[] = $node;
    }
    return [
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $list,
    ];
}

function tksr_schema_faq(array $faqs): array {
    $entities = [];
    foreach ($faqs as $q) {
        $entities[] = [
            '@type' => 'Question',
            'name'  => $q['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => $q['a'],
            ],
        ];
    }
    return [
        '@type'      => 'FAQPage',
        'mainEntity' => $entities,
    ];
}

function tksr_schema_local_business(): array {
    $node = [
        '@type'      => 'LocalBusiness',
        '@id'        => TKSR_SITE_URL . '/#localbusiness',
        'name'       => TKSR_LEGAL_NAME,
        'alternateName' => TKSR_SITE_NAME,
        'url'        => TKSR_SITE_URL,
        'image'      => TKSR_SITE_URL . TKSR_LOGO,
        'email'      => TKSR_EMAIL,
        'priceRange' => '€€',
        'areaServed' => [
            '@type' => 'Country',
            'name'  => 'Netherlands',
        ],
        'openingHoursSpecification' => [
            [
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday','Tuesday','Wednesday','Thursday','Friday'],
                'opens'     => '09:00',
                'closes'    => '17:30',
            ],
            [
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => 'Saturday',
                'opens'     => '10:00',
                'closes'    => '14:00',
            ],
        ],
    ];

    if (TKSR_PHONE) {
        $node['telephone'] = TKSR_PHONE;
    }

    if (TKSR_ADDRESS) {
        $node['address'] = [
            '@type'         => 'PostalAddress',
            'streetAddress' => TKSR_ADDRESS,
            'addressCountry' => 'NL',
        ];
    }

    return $node;
}

function tksr_schema_page(string $type, string $name, string $description, ?string $url = null): array {
    $url = $url ?? tksr_current_url();
    return [
        '@type'       => $type,   // AboutPage | ContactPage | FAQPage | WebPage
        '@id'         => $url . '#page',
        'url'         => $url,
        'name'        => $name,
        'description' => $description,
        'inLanguage'  => 'nl-NL',
        'isPartOf'    => ['@id' => TKSR_SITE_URL . '/#website'],
        'about'       => ['@id' => TKSR_SITE_URL . '/#organization'],
    ];
}

function tksr_schema_blog(): array {
    return [
        '@type'      => 'Blog',
        '@id'        => TKSR_SITE_URL . '/blog/#blog',
        'url'        => TKSR_SITE_URL . '/blog/',
        'name'       => 'TravelKit SR Blog',
        'description' => 'Reisadvies, Entry Fee-updates en praktische tips voor uw reis naar Suriname.',
        'inLanguage' => 'nl-NL',
        'publisher'  => ['@id' => TKSR_SITE_URL . '/#organization'],
    ];
}

function tksr_schema_blog_posting(array $post): array {
    $url   = TKSR_SITE_URL . '/blog/post.php?slug=' . rawurlencode($post['slug']);
    $node  = [
        '@type'         => 'BlogPosting',
        '@id'           => $url . '#article',
        'mainEntityOfPage' => $url,
        'headline'      => $post['title'],
        'description'   => $post['excerpt'] ?? '',
        'inLanguage'    => 'nl-NL',
        'datePublished' => $post['date'] ?? '',
        'dateModified'  => $post['modified'] ?? ($post['date'] ?? ''),
        'author'        => [
            '@type' => 'Organization',
            'name'  => $post['author'] ?? TKSR_LEGAL_NAME,
        ],
        'publisher'     => ['@id' => TKSR_SITE_URL . '/#organization'],
        'articleSection' => $post['category'] ?? null,
        'wordCount'     => str_word_count(strip_tags((string)($post['content'] ?? ''))),
        'keywords'      => $post['keywords'] ?? '',
    ];
    if (!empty($post['featured_image'])) {
        $node['image'] = [
            '@type' => 'ImageObject',
            'url'   => TKSR_SITE_URL . $post['featured_image'],
        ];
    }
    return array_filter($node, fn($v) => $v !== null && $v !== '');
}

function tksr_render_schema(): void {
    if (empty($GLOBALS['tksr_schema_graph'])) return;
    $graph = [
        '@context' => 'https://schema.org',
        '@graph'   => $GLOBALS['tksr_schema_graph'],
    ];
    echo '<script type="application/ld+json">' . PHP_EOL;
    echo json_encode($graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    echo PHP_EOL . '</script>' . PHP_EOL;
}
