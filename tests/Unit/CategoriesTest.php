<?php

declare(strict_types=1);

namespace ZdenekGebauer\HeurekaCzFeed;

use Codeception\Test\Unit;
use Tests\Support\UnitTester;

class CategoriesTest extends Unit
{
    protected UnitTester $tester;

    public function testParse(): void
    {
        $this->tester->assertSame(
            [
                1486 => 'Heureka.cz | Auto-moto | Auta',
                5813 => 'Heureka.cz | Auto-moto | Náplně a kapaliny | Čističe brzd',
            ],
            iterator_to_array(new Categories()->parse(__DIR__ . '/../Support/Data/categories.xml')),
        );
    }

    public function testParseIgnoresEarlierLibxmlError(): void
    {
        $useErrors = libxml_use_internal_errors(true);
        try {
            $this->tester->assertFalse(simplexml_load_string('<broken>'));
            $categories = iterator_to_array(new Categories()->parse(__DIR__ . '/../Support/Data/categories.xml'));
            $this->tester->assertCount(2, $categories);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($useErrors);
        }
    }

    public function testParseRejectsInvalidXml(): void
    {
        $file = __DIR__ . '/../Support/Data/categories-invalid.xml';
        $useErrors = libxml_use_internal_errors(false);
        try {
            $this->tester->expectThrowable(
                new \RuntimeException(
                    'invalid XML in ' . $file . ': Opening and ending tag mismatch: CATEGORY line 7 and HEUREKA',
                ),
                static function () use ($file): void {
                    iterator_to_array(new Categories()->parse($file));
                },
            );
            $this->tester->assertFalse(libxml_use_internal_errors());
            $this->tester->assertFalse(libxml_get_last_error());
        } finally {
            libxml_use_internal_errors($useErrors);
        }
    }

    public function testParseRejectsMissingFile(): void
    {
        foreach ([__DIR__ . '/../Support/Data/missing.xml', __DIR__] as $file) {
            $this->tester->expectThrowable(
                new \RuntimeException('cannot open ' . $file),
                static function () use ($file): void {
                    iterator_to_array(new Categories()->parse($file));
                },
            );
        }
    }

    public function testParseRestoresLibxmlErrorHandling(): void
    {
        $useErrors = libxml_use_internal_errors(false);
        try {
            iterator_to_array(new Categories()->parse(__DIR__ . '/../Support/Data/categories.xml'));
            $this->tester->assertFalse(libxml_use_internal_errors());
        } finally {
            libxml_use_internal_errors($useErrors);
        }
    }

    public function testParseYieldsIntegerIds(): void
    {
        $ids = [];
        foreach (new Categories()->parse(__DIR__ . '/../Support/Data/categories.xml') as $id => $categoryText) {
            $ids[] = $id;
        }
        $this->tester->assertSame([1486, 5813], $ids);
    }
}
