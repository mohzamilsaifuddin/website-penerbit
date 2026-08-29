<?php

declare(strict_types=1);

namespace App\Helpers;

/**
 * SEO & Structured Data Helper
 */
class Seo
{
    /**
     * Generate JSON-LD Schema for Organization
     */
    public static function organizationSchema(array $settings, string $baseUrl): string
    {
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'PublishingBusiness',
            'name' => $settings['site_name'] ?? 'Pustaka Cendekia Nusantara',
            'url' => $baseUrl,
            'logo' => $baseUrl . ($settings['logo'] ?? '/assets/img/logo.svg'),
            'description' => $settings['default_meta_description'] ?? '',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $settings['address'] ?? '',
                'addressCountry' => 'ID'
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => $settings['phone'] ?? '',
                'contactType' => 'Customer Service',
                'availableLanguage' => ['Indonesian', 'English']
            ],
            'sameAs' => array_values(array_filter([
                $settings['instagram_url'] ?? null,
                $settings['tiktok_url'] ?? null,
            ]))
        ];

        return '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    }

    /**
     * Generate JSON-LD Schema for Book Detail
     */
    public static function bookSchema(array $book, string $baseUrl): string
    {
        $authors = [];
        if (!empty($book['authors'])) {
            foreach ($book['authors'] as $author) {
                $authors[] = [
                    '@type' => 'Person',
                    'name' => $author['name']
                ];
            }
        } elseif (!empty($book['author_name'])) {
            $authors[] = [
                '@type' => 'Person',
                'name' => $book['author_name']
            ];
        }

        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Book',
            'name' => $book['title'],
            'url' => $baseUrl . '/buku/' . $book['slug'],
            'image' => !empty($book['cover_path']) ? $baseUrl . $book['cover_path'] : null,
            'description' => Format::truncate(strip_tags($book['synopsis']), 200),
            'isbn' => $book['isbn'] ?? null,
            'numberOfPages' => $book['page_count'] ?? null,
            'datePublished' => (string)($book['publication_year'] ?? date('Y')),
            'publisher' => [
                '@type' => 'Organization',
                'name' => $book['publisher_name'] ?? 'Pustaka Cendekia Nusantara'
            ],
            'author' => $authors,
            'offers' => [
                '@type' => 'Offer',
                'price' => (string)($book['price'] ?? 0),
                'priceCurrency' => 'IDR',
                'availability' => 'https://schema.org/InStock',
                'url' => $baseUrl . '/buku/' . $book['slug']
            ]
        ];

        return '<script type="application/ld+json">' . json_encode(array_filter($data), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    }

    /**
     * Generate JSON-LD Schema for FAQ Page
     */
    public static function faqSchema(array $faqs): string
    {
        $entities = [];
        foreach ($faqs as $faq) {
            $entities[] = [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => strip_tags($faq['answer'])
                ]
            ];
        }

        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $entities
        ];

        return '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    }

    /**
     * Generate JSON-LD Schema for Breadcrumbs
     */
    public static function breadcrumbSchema(array $crumbs, string $baseUrl): string
    {
        $itemList = [];
        $position = 1;

        foreach ($crumbs as $name => $path) {
            $itemList[] = [
                '@type' => 'ListItem',
                'position' => $position++,
                'name' => $name,
                'item' => str_starts_with($path, 'http') ? $path : $baseUrl . $path
            ];
        }

        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $itemList
        ];

        return '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    }
}
