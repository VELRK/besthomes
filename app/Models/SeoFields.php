<?php

namespace App\Models;

/**
 * Shared SEO field helpers for Models.
 */
trait SeoFields
{
    /** @return list<string> */
    protected function seoDbFields(): array
    {
        return [
            'seo_title',
            'seo_description',
            'seo_keywords',
            'seo_slug',
            'seo_canonical_url',
            'seo_robots',
            'seo_og_title',
            'seo_og_description',
            'seo_og_image',
            'seo_head_tags',
            'seo_header_scripts',
            'seo_footer_scripts',
        ];
    }

    public function seoToApi(array $row): array
    {
        return [
            'title'         => $row['seo_title'] ?? null,
            'description'   => $row['seo_description'] ?? null,
            'keywords'      => $row['seo_keywords'] ?? null,
            'slug'          => $row['seo_slug'] ?? null,
            'canonicalUrl'  => $row['seo_canonical_url'] ?? null,
            'robots'        => $row['seo_robots'] ?? 'index,follow',
            'ogTitle'       => $row['seo_og_title'] ?? null,
            'ogDescription' => $row['seo_og_description'] ?? null,
            'ogImage'       => $row['seo_og_image'] ?? null,
            'headTags'      => $row['seo_head_tags'] ?? null,
            'headerScripts' => $row['seo_header_scripts'] ?? null,
            'footerScripts' => $row['seo_footer_scripts'] ?? null,
        ];
    }

    public function seoFromApi(array $data): array
    {
        // Prefer nested seo object to avoid clashing with entity title/description
        $source = (isset($data['seo']) && is_array($data['seo'])) ? $data['seo'] : $data;

        $map = [
            'title'                => 'seo_title',
            'description'          => 'seo_description',
            'keywords'             => 'seo_keywords',
            'slug'                 => 'seo_slug',
            'canonicalUrl'         => 'seo_canonical_url',
            'robots'               => 'seo_robots',
            'ogTitle'              => 'seo_og_title',
            'ogDescription'        => 'seo_og_description',
            'ogImage'              => 'seo_og_image',
            'headTags'             => 'seo_head_tags',
            'headerScripts'        => 'seo_header_scripts',
            'footerScripts'        => 'seo_footer_scripts',
            'seoTitle'             => 'seo_title',
            'seoDescription'       => 'seo_description',
            'seoKeywords'          => 'seo_keywords',
            'seoSlug'              => 'seo_slug',
            'seoCanonicalUrl'      => 'seo_canonical_url',
            'seoRobots'            => 'seo_robots',
            'seoOgTitle'           => 'seo_og_title',
            'seoOgDescription'     => 'seo_og_description',
            'seoOgImage'           => 'seo_og_image',
            'seoHeadTags'          => 'seo_head_tags',
            'seoHeaderScripts'     => 'seo_header_scripts',
            'seoFooterScripts'     => 'seo_footer_scripts',
            'seo_title'            => 'seo_title',
            'seo_description'      => 'seo_description',
            'seo_keywords'         => 'seo_keywords',
            'seo_slug'             => 'seo_slug',
            'seo_canonical_url'    => 'seo_canonical_url',
            'seo_robots'           => 'seo_robots',
            'seo_og_title'         => 'seo_og_title',
            'seo_og_description'   => 'seo_og_description',
            'seo_og_image'         => 'seo_og_image',
            'seo_head_tags'        => 'seo_head_tags',
            'seo_header_scripts'   => 'seo_header_scripts',
            'seo_footer_scripts'   => 'seo_footer_scripts',
        ];

        // If top-level (no nested seo), ignore bare title/description — those belong to the entity
        $nested = isset($data['seo']) && is_array($data['seo']);
        $entityClash = ['title', 'description'];

        $out = [];
        foreach ($map as $api => $db) {
            if (! $nested && in_array($api, $entityClash, true)) {
                continue;
            }
            if (array_key_exists($api, $source)) {
                $out[$db] = $source[$api];
            }
        }

        return $out;
    }

    /** Collect SEO fields from admin POST. */
    public static function seoFromRequest($request): array
    {
        return [
            'seo_title'          => $request->getPost('seo_title'),
            'seo_description'    => $request->getPost('seo_description'),
            'seo_keywords'       => $request->getPost('seo_keywords'),
            'seo_slug'           => $request->getPost('seo_slug'),
            'seo_canonical_url'  => $request->getPost('seo_canonical_url'),
            'seo_robots'         => $request->getPost('seo_robots') ?: 'index,follow',
            'seo_og_title'       => $request->getPost('seo_og_title'),
            'seo_og_description' => $request->getPost('seo_og_description'),
            'seo_og_image'       => $request->getPost('seo_og_image'),
            'seo_head_tags'      => $request->getPost('seo_head_tags'),
            'seo_header_scripts' => $request->getPost('seo_header_scripts'),
            'seo_footer_scripts' => $request->getPost('seo_footer_scripts'),
        ];
    }
}
