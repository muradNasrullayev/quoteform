<?php

declare(strict_types=1);

namespace Quoteform\Tests\Integration;

use Quoteform\Admin\PluginLinks;
use Quoteform\Admin\ReviewNotice;
use Quoteform\Entries\EntriesTable;
use Quoteform\Entries\EntryRepository;
use Quoteform\Support\Activation;
use Quoteform\Support\Capabilities;
use WP_UnitTestCase;

final class ReviewNoticeTest extends WP_UnitTestCase
{
    /** @var int */
    private $userId;

    protected function setUp(): void
    {
        parent::setUp();

        Activation::activate();
        EntriesTable::maybeUpgrade();

        $this->userId = $this->factory->user->create( [ 'role' => 'administrator' ] );
        wp_set_current_user( $this->userId );
    }

    protected function tearDown(): void
    {
        set_current_screen( 'front' );
        Capabilities::revokeFromAllRoles();
        parent::tearDown();
    }

    private function receiveEntry(): void
    {
        $id = ( new EntryRepository() )->insert(
            [
                'form_id'    => 1,
                'status'     => 'completed',
                'total'      => 10.0,
                'currency'   => 'USD',
                'data'       => [],
                'breakdown'  => [],
                'user_id'    => null,
                'ip'         => null,
                'user_agent' => null,
            ]
        );

        $this->assertGreaterThan( 0, $id );
    }

    private function output( string $screenId ): string
    {
        set_current_screen( $screenId );

        ob_start();
        ReviewNotice::render();

        return (string) ob_get_clean();
    }

    public function testRegisterHooksTheNoticeAndItsHandler(): void
    {
        ReviewNotice::register();

        $this->assertSame( 10, has_action( 'admin_notices', [ ReviewNotice::class, 'render' ] ) );
        $this->assertSame( 10, has_action( 'admin_post_' . ReviewNotice::ACTION, [ ReviewNotice::class, 'handle' ] ) );
    }

    public function testStaysHiddenUntilTheFirstEntryArrives(): void
    {
        $this->assertFalse( ReviewNotice::shouldShow( 'dashboard' ) );
        $this->assertSame( '', $this->output( 'dashboard' ) );

        $this->receiveEntry();

        $this->assertTrue( ReviewNotice::shouldShow( 'dashboard' ) );
    }

    public function testShowsOnlyOnTheDashboardAndQuoteformScreens(): void
    {
        $this->receiveEntry();

        foreach ( [ 'dashboard', 'toplevel_page_quoteform', 'quoteform_page_quoteform-entries', 'toplevel_page_quoteform-entries' ] as $screen ) {
            $this->assertTrue( ReviewNotice::shouldShow( $screen ), $screen );
        }

        foreach ( [ 'plugins', 'edit-post', 'toplevel_page_quoteform-other', 'toplevel_page_other' ] as $screen ) {
            $this->assertFalse( ReviewNotice::shouldShow( $screen ), $screen );
        }
    }

    public function testStaysHiddenFromUsersWhoCannotManageForms(): void
    {
        $this->receiveEntry();
        wp_set_current_user( $this->factory->user->create( [ 'role' => 'editor' ] ) );

        $this->assertFalse( ReviewNotice::shouldShow( 'dashboard' ) );
    }

    public function testTheNoticeSaysFreeAndLinksToTheReviewForm(): void
    {
        $this->receiveEntry();
        $html = $this->output( 'dashboard' );

        $this->assertStringContainsString( 'it will always stay free', $html );
        $this->assertStringContainsString( '5-star review', $html );
        $this->assertStringContainsString( 'href="' . PluginLinks::REVIEW_URL . '"', $html );
        $this->assertStringContainsString( 'is-dismissible', $html );
    }

    public function testDoneHidesTheNoticeForGoodButOnlyForThatUser(): void
    {
        $this->receiveEntry();
        ReviewNotice::remember( $this->userId, 'done' );

        $this->assertFalse( ReviewNotice::shouldShow( 'dashboard' ) );

        wp_set_current_user( $this->factory->user->create( [ 'role' => 'administrator' ] ) );
        $this->assertTrue( ReviewNotice::shouldShow( 'dashboard' ) );
    }

    public function testLaterHidesTheNoticeForThirtyDays(): void
    {
        $this->receiveEntry();
        ReviewNotice::remember( $this->userId, 'later' );

        $this->assertFalse( ReviewNotice::shouldShow( 'dashboard' ) );
        $this->assertEqualsWithDelta( time() + 30 * DAY_IN_SECONDS, (int) get_user_meta( $this->userId, ReviewNotice::META, true ), 5 );

        update_user_meta( $this->userId, ReviewNotice::META, (string) ( time() - 1 ) );
        $this->assertTrue( ReviewNotice::shouldShow( 'dashboard' ) );
    }

    public function testAnUnknownChoiceStoresNothing(): void
    {
        ReviewNotice::remember( $this->userId, 'other' );

        $this->assertSame( '', get_user_meta( $this->userId, ReviewNotice::META, true ) );
    }
}
