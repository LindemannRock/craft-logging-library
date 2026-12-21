<?php
/**
 * Logging Library plugin for Craft CMS 5.x
 *
 * @copyright Copyright (c) 2026 LindemannRock
 */

declare(strict_types=1);

namespace lindemannrock\logginglibrary\tests\Integration;

use Craft;
use lindemannrock\base\testing\IntegrationTestCase;

/**
 * @since 5.21.3
 */
final class TranslationLocaleResolutionTest extends IntegrationTestCase
{
    public function testBokmalResolvesWithoutChangingNynorsk(): void
    {
        $root = dirname(__DIR__, 2) . '/src/translations';
        $messages = require $root . '/no/logging-library.php';
        self::assertSame($messages, require $root . '/nb/logging-library.php');
        $key = 'Logs';
        self::assertNotSame($key, $messages[$key]);

        foreach (['nb', 'nb-NO', 'no', 'no-NO'] as $language) {
            self::assertSame($messages[$key], Craft::t('logging-library', $key, [], $language), $language);
        }
        foreach (['nn', 'nn-NO'] as $language) {
            self::assertSame($key, Craft::t('logging-library', $key, [], $language), $language);
        }
    }
}
