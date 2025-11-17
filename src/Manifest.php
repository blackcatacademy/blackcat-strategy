<?php

declare(strict_types=1);

namespace BlackCat\Strategy;

/**
 * Auto-generated descriptor stub to anchor blackcat-strategy source tree.
 * Populate orchestrators/services per docs/ROADMAP.md.
 */
final class Manifest
{
    public const REPOSITORY = 'blackcat-strategy';

    public static function describe(): array
    {
        return [
            'repository' => self::REPOSITORY,
            'role' => 'Strategy & OKR planning.',
            'integrations' => 'Houses long-term plans, OKRs, and AI guidelines for leadership.',
            'status' => 'bootstrap',
        ];
    }
}
