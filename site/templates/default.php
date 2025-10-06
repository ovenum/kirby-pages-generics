<?php

/**
 * @var \Kirby\Cms\Page $page
 */

use App\PagesGenericsTest;

$testPage = PagesGenericsTest::pagesTest()->first();



?>
<h1><?= $testPage->testMethod() ?></h1>
