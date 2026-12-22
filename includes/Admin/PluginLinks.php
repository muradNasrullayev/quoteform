<?php

declare(strict_types=1);

namespace Quoteform\Admin;

/**
 * Rəy və əlaqə linkləri: Plugins siyahısındakı sətir və Quoteform ekranları.
 *
 * Burada yalnız sətir linki var; ilk müraciətdən sonrakı bildiriş `ReviewNotice`-dadır.
 */
final class PluginLinks
{
    public const REVIEW_URL = 'https://wordpress.org/support/plugin/quoteform/reviews/#new-post';
    public const SUPPORT_EMAIL = 'muradnesrullayev19@gmail.com';

    public static function register(): void
    {
        add_filter( 'plugin_row_meta', [ self::class, 'rowMeta' ], 10, 2 );
    }

    /**
     * @param string[] $links
     * @return string[]
     */
    public static function rowMeta( array $links, string $pluginFile ): array
    {
        if ( ! defined( 'QFORM_FILE' ) || plugin_basename( QFORM_FILE ) !== $pluginFile ) {
            return $links;
        }

        $links[] = sprintf(
            '<a href="%s" target="_blank" rel="noopener noreferrer">%s</a>',
            esc_url( self::REVIEW_URL ),
            esc_html__( 'Rate Quoteform', 'quoteform' )
        );

        $links[] = sprintf(
            '<a href="%s">%s</a>',
            esc_url( self::supportUrl() ),
            esc_html__( 'Email support', 'quoteform' )
        );

        return $links;
    }

    /**
     * Quoteform ekranlarının yuxarısındakı əlaqə sətri.
     */
    public static function renderContact(): void
    {
        printf(
            '<p class="quoteform_contact" style="margin:0 0 12px;text-align:right">%1$s <a href="%2$s"><strong>%3$s</strong></a></p>',
            esc_html__( 'Questions, problems or ideas? Email us:', 'quoteform' ),
            esc_url( self::supportUrl() ),
            esc_html( self::SUPPORT_EMAIL )
        );
    }

    private static function supportUrl(): string
    {
        return 'mailto:' . self::SUPPORT_EMAIL . '?subject=Quoteform';
    }
}
