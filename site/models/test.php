<?php

use Kirby\Cms\Page;

class TestPage extends Page
{

    public function testMethod(): string
    {
        return 'Hello testMethod';
    }
}
