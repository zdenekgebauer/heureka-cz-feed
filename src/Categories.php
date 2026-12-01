<?php

declare(strict_types=1);

namespace ZdenekGebauer\HeurekaCzFeed;

/**
 * @see https://www.heureka.cz/direct/xml-export/shops/heureka-sekce.xml
 * @see https://www.heureka.sk/direct/xml-export/shops/heureka-sekce.xml
 */
class Categories
{
    /**
     * @throws \RuntimeException when the file cannot be read or is not well-formed XML
     *
     * @return \Generator<int, string>
     */
    public function parse(string $file): \Generator
    {
        if (!is_file($file) || !is_readable($file)) {
            throw new \RuntimeException('cannot open ' . $file);
        }
        $reader = \XMLReader::fromUri($file);
        $useErrors = libxml_use_internal_errors(true);
        libxml_clear_errors();
        try {
            // CATEGORY_ID precedes CATEGORY_FULLNAME of the same category; only leaves carry a full name
            $categoryId = 0;
            while ($reader->read()) {
                if ($reader->nodeType !== \XMLReader::ELEMENT) {
                    continue;
                }
                if ($reader->name === 'CATEGORY_ID') {
                    $categoryId = (int)$reader->readString();
                } elseif ($reader->name === 'CATEGORY_FULLNAME') {
                    $fullName = trim($reader->readString());
                    if ($categoryId > 0 && $fullName !== '') {
                        yield $categoryId => $fullName;
                    }
                    $categoryId = 0;
                }
            }
            $error = libxml_get_last_error();
            if ($error instanceof \LibXMLError) {
                throw new \RuntimeException('invalid XML in ' . $file . ': ' . trim($error->message));
            }
        } finally {
            $reader->close();
            libxml_clear_errors();
            libxml_use_internal_errors($useErrors);
        }
    }
}
