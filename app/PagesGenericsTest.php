<?php

namespace App;

use Kirby\Cms\Pages;
use Kirby\Toolkit\Collection;
use TestPage;

class PagesGenericsTest
{
    /** @return Pages<TestPage> */
    public static function pagesTest(): Pages
    {
        return new Pages([]);
    }

    public static function collectionTest(): Collection
    {
        return new Collection([]);
    }
}
