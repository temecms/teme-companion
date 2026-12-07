<?php

declare(strict_types=1);

namespace Teme\Companion\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Teme\Companion\Api\Statuses;

final class StatusesTest extends TestCase
{
    /** @var array<string,bool> */
    private const REGISTERED = [
        'publish' => false, 'future' => false, 'draft' => false, 'pending' => false, 'private' => false,
        'trash' => true, 'auto-draft' => true, 'inherit' => true,
        'pitch' => false, 'assigned' => false, 'wc-completed' => false, 'hidden-step' => true,
    ];

    public function test_with_no_statuses_asked_for_it_answers_the_default_five(): void
    {
        $this->assertSame(['publish', 'future', 'draft', 'pending', 'private'], Statuses::allowed('', self::REGISTERED));
        $this->assertSame(['publish', 'future', 'draft', 'pending', 'private'], Statuses::allowed(null, self::REGISTERED));
    }

    public function test_an_editorial_status_registered_on_the_site_is_answered_when_asked_for(): void
    {
        $this->assertSame(['publish', 'pitch', 'assigned'], Statuses::allowed('publish,pitch,assigned', self::REGISTERED));
    }

    public function test_bookkeeping_trash_shop_and_internal_statuses_are_never_answered(): void
    {
        $this->assertSame([], Statuses::allowed('auto-draft,inherit,trash,wc-completed,hidden-step', self::REGISTERED));
    }

    public function test_a_status_not_registered_on_the_site_is_left_out(): void
    {
        $this->assertSame(['draft'], Statuses::allowed('draft, made-up', self::REGISTERED));
    }

    public function test_the_default_five_are_answered_even_if_a_site_does_not_list_them(): void
    {
        $this->assertSame(['publish', 'private'], Statuses::allowed('publish,private', []));
    }
}
