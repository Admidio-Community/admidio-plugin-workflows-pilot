<?php

declare(strict_types=1);

use Admidio\Infrastructure\Language;

const FIXTURE_VERSION = '0.1.0-rc.1';

/** EN: Public API probe only. DE: Ausschließlich Prüfung der öffentlichen API. */
function fixtureLanguage(Language $language): string
{
    return $language->get('FIXTURE_TITLE');
}
