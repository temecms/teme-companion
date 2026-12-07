<?php
/**
 * @package Teme\Companion
 * @license GPL-2.0-or-later
 */

declare(strict_types=1);

namespace Teme\Companion\Api;

/**
 * Which post statuses the content route answers for. With no statuses asked for, the five
 * every Teme version knows. When Teme names others, such as an editorial plugin's "pitch",
 * any status registered on the site, except WordPress's own bookkeeping ones, trash,
 * WooCommerce's order statuses and statuses registered as internal.
 */
final class Statuses
{
    public const DEFAULTS = ['publish', 'future', 'draft', 'pending', 'private'];

    private const NEVER = ['auto-draft', 'inherit', 'trash'];

    /**
     * @param  string|mixed  $requested  the `statuses` parameter, comma separated
     * @param  array<string,bool>  $registered  each registered status, mapped to whether it is internal
     * @return list<string>
     */
    public static function allowed($requested, array $registered): array
    {
        $given = array_values(array_unique(array_filter(array_map('trim', explode(',', is_string($requested) ? $requested : '')))));

        if ($given === []) {
            return self::DEFAULTS;
        }

        return array_values(array_filter($given, static function (string $status) use ($registered): bool {
            if (in_array($status, self::DEFAULTS, true)) {
                return true;
            }

            if (in_array($status, self::NEVER, true) || strpos($status, 'wc-') === 0) {
                return false;
            }

            return array_key_exists($status, $registered) && $registered[$status] === false;
        }));
    }

    /**
     * Every status registered on the site, mapped to whether it is internal.
     *
     * @return array<string,bool>
     */
    public static function registered(): array
    {
        $statuses = [];
        foreach (get_post_stati([], 'objects') as $name => $status) {
            $statuses[(string) $name] = (bool) ($status->internal ?? false);
        }

        return $statuses;
    }
}
