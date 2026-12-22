<?php

declare(strict_types=1);

namespace Quoteform\Admin;

use Quoteform\Entries\EntryRepository;
use Quoteform\Support\Capabilities;

/**
 * WordPress.org rəyi istəyən admin bildirişi.
 *
 * Yalnız plugin işini gördükdən sonra çıxır: ən azı bir müraciət gəlib. Yalnız
 * Dashboard-da və Quoteform ekranlarında görünür, hər istifadəçi onu həmişəlik
 * bağlaya və ya 30 gün təxirə sala bilər (wp.org qaydası 11). Rəyin əvəzində
 * heç nə təklif olunmur (qayda 9).
 */
final class ReviewNotice
{
    /** `done` = həmişəlik bağlanıb; ədəd = bu vaxta qədər təxirə salınıb. */
    public const META        = 'qform_review_notice';
    public const ACTION      = 'qform_review_notice';
    public const SNOOZE_DAYS = 30;

    private const DONE = 'done';

    public static function register(): void
    {
        add_action( 'admin_notices', [ self::class, 'render' ] );
        add_action( 'admin_post_' . self::ACTION, [ self::class, 'handle' ] );
    }

    public static function shouldShow( string $screenId ): bool
    {
        if ( 'dashboard' !== $screenId && 1 !== preg_match( '/_page_quoteform(-entries)?\z/', $screenId ) ) {
            return false;
        }

        if ( ! current_user_can( Capabilities::MANAGE_FORMS ) ) {
            return false;
        }

        $state = get_user_meta( get_current_user_id(), self::META, true );

        if ( self::DONE === $state || ( is_numeric( $state ) && (int) $state > time() ) ) {
            return false;
        }

        return ( new EntryRepository() )->hasCompleted();
    }

    public static function render(): void
    {
        $screen = get_current_screen();

        if ( null === $screen || ! self::shouldShow( $screen->id ) ) {
            return;
        }

        // `inline`: WordPress bildirişi ilk başlığın altına köçürür, o başlıq isə React ağacının içindədir.
        printf(
            '<div id="quoteform-review-notice" class="notice notice-info inline is-dismissible" style="margin:15px 20px 15px 0" data-dismiss-url="%1$s"><p><strong>%2$s</strong></p><p>%3$s</p><p><a class="button button-primary" href="%4$s" target="_blank" rel="noopener noreferrer" data-quoteform-review="open"><span aria-hidden="true">★★★★★</span> %5$s</a> <a class="button" href="%6$s" data-quoteform-review="later">%7$s</a> <a class="button-link" style="margin-left:8px;line-height:2.15" href="%1$s" data-quoteform-review="done">%8$s</a></p></div>',
            esc_url( self::url( 'done' ) ),
            esc_html__( 'Your quote form works: visitors are sending you quotes!', 'quoteform' ),
            esc_html__( 'Quoteform is free, and it will always stay free. If it helps you, we would love your support: a 5-star review on WordPress.org makes us happy and motivates us to keep improving this free project.', 'quoteform' ),
            esc_url( PluginLinks::REVIEW_URL ),
            esc_html__( 'Leave a 5-star review', 'quoteform' ),
            esc_url( self::url( 'later' ) ),
            esc_html__( 'Maybe later', 'quoteform' ),
            esc_html__( 'I already did', 'quoteform' )
        );

        // Skript olmadan da linklər işləyir; skript yalnız səhifənin yenilənməsinin qarşısını alır.
        wp_print_inline_script_tag(
            <<<'JS'
( function () {
	var notice = document.getElementById( 'quoteform-review-notice' );

	notice.addEventListener( 'click', function ( event ) {
		var link = event.target.closest( '[data-quoteform-review]' );
		var closed = event.target.closest( '.notice-dismiss' );

		if ( ! link && ! closed ) {
			return;
		}

		var opens = link && link.getAttribute( 'data-quoteform-review' ) === 'open';

		if ( link && ! opens ) {
			event.preventDefault();
		}

		window.fetch( link && ! opens ? link.href : notice.getAttribute( 'data-dismiss-url' ), {
			credentials: 'same-origin',
			keepalive: true,
			redirect: 'manual',
		} );

		if ( link ) {
			notice.hidden = true;
			notice.style.display = 'none';
		}
	} );
}() );
JS
        );
    }

    public static function handle(): void
    {
        if ( ! current_user_can( Capabilities::MANAGE_FORMS ) ) {
            wp_die( esc_html__( 'You are not allowed to do this.', 'quoteform' ), '', [ 'response' => 403 ] );
        }

        check_admin_referer( self::ACTION );

        self::remember( get_current_user_id(), isset( $_GET['choice'] ) ? sanitize_key( wp_unslash( $_GET['choice'] ) ) : '' );

        $back = wp_get_referer();

        wp_safe_redirect( false !== $back ? $back : admin_url() );
        exit;
    }

    public static function remember( int $userId, string $choice ): void
    {
        if ( 'later' === $choice ) {
            update_user_meta( $userId, self::META, (string) ( time() + self::SNOOZE_DAYS * DAY_IN_SECONDS ) );
        } elseif ( 'done' === $choice ) {
            update_user_meta( $userId, self::META, self::DONE );
        }
    }

    private static function url( string $choice ): string
    {
        return wp_nonce_url(
            add_query_arg( [ 'action' => self::ACTION, 'choice' => $choice ], admin_url( 'admin-post.php' ) ),
            self::ACTION
        );
    }
}
