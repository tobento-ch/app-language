<?php

/**
 * TOBENTO
 *
 * @copyright   Tobias Strub, TOBENTO
 * @license     MIT License, see LICENSE file distributed with this source code.
 * @author      Tobias Strub
 * @link        https://www.tobento.ch
 */

declare(strict_types=1);

namespace Tobento\App\Language\Test;

use PHPUnit\Framework\TestCase;
use Tobento\App\Language\ContentLanguages;
use Tobento\App\Language\ContentLanguagesInterface;
use Tobento\Service\Language\LanguageException;
use Tobento\Service\Language\LanguageFactory;
use Tobento\Service\Language\LanguageInterface;
use Tobento\Service\Language\Languages;
use Tobento\Service\Language\LanguagesInterface;

class ContentLanguagesTest extends TestCase
{
    protected function createLanguages(): Languages
    {
        $languageFactory = new LanguageFactory();

        return new Languages(
            $languageFactory->createLanguage(locale: 'en', name: 'English', key: 'en', id: 1, default: true),
            $languageFactory->createLanguage(locale: 'de', name: 'Deutsch', key: 'de', id: 2, fallback: 'en'),
            $languageFactory->createLanguage(locale: 'fr', name: 'Français', key: 'fr', id: 3, domain: 'example.fr', active: false),
        );
    }

    public function testThatImplementsInterfaces()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $this->assertInstanceOf(ContentLanguagesInterface::class, $contentLanguages);
        $this->assertInstanceOf(LanguagesInterface::class, $contentLanguages);
        $this->assertInstanceOf(\IteratorAggregate::class, $contentLanguages);
    }

    public function testLanguagesMethodReturnsGivenLanguages()
    {
        $languages = $this->createLanguages();
        $contentLanguages = new ContentLanguages(languages: $languages);

        $this->assertSame($languages, $contentLanguages->languages());
    }

    public function testDefaultValues()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        // get() falls back by default:
        $this->assertSame('en', $contentLanguages->get(languageKey: 'it')?->key());

        // column() returns the locales by default:
        $this->assertSame(['en', 'de', 'fr'], $contentLanguages->column());

        // active() returns the active languages by default:
        $this->assertSame(['en', 'de'], $contentLanguages->active()->column(columnKey: 'key'));

        // fallbacks() are indexed by locale by default:
        $this->assertSame(['de' => 'en'], $contentLanguages->fallbacks());
    }

    public function testHasMethodReturnsTrueIfLanguageExists()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $this->assertTrue($contentLanguages->has(languageKey: 'de'));
        $this->assertTrue($contentLanguages->has(languageKey: 2));

        // case-insensitive:
        $this->assertTrue($contentLanguages->has(languageKey: 'DE'));
    }

    public function testHasMethodReturnsFalseIfLanguageDoesNotExist()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $this->assertFalse($contentLanguages->has(languageKey: 'it'));
        $this->assertFalse($contentLanguages->has(languageKey: 9));
    }

    public function testGetMethodReturnsLanguage()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $language = $contentLanguages->get(languageKey: 'de', fallback: true);

        $this->assertInstanceOf(LanguageInterface::class, $language);
        $this->assertSame('de', $language->key());
    }

    public function testGetMethodReturnsDefaultLanguageIfLanguageDoesNotExistWithFallback()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $this->assertSame('en', $contentLanguages->get(languageKey: 'it', fallback: true)?->key());
    }

    public function testGetMethodReturnsNullIfLanguageDoesNotExistWithoutFallback()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $this->assertNull($contentLanguages->get(languageKey: 'it', fallback: false));
    }

    public function testColumnMethodReturnsColumn()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $this->assertSame(['en', 'de', 'fr'], $contentLanguages->column(columnKey: 'key'));
    }

    public function testColumnMethodReturnsColumnIndexedByKey()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $this->assertSame(
            ['en' => 'English', 'de' => 'Deutsch', 'fr' => 'Français'],
            $contentLanguages->column(columnKey: 'name', indexKey: 'key'),
        );
    }

    public function testDefaultMethodReturnsDefaultLanguage()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $this->assertSame('en', $contentLanguages->default()->key());
    }

    public function testDefaultMethodThrowsLanguageExceptionIfNoDefaultLanguage()
    {
        $this->expectException(LanguageException::class);
        $this->expectExceptionMessage('No default language found');

        $languages = new Languages(new LanguageFactory()->createLanguage(locale: 'de'));

        new ContentLanguages(languages: $languages)->default();
    }

    public function testCurrentMethodReturnsDefaultLanguageIfNotSet()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $this->assertSame('en', $contentLanguages->current()->key());
    }

    public function testCurrentMethodChangesCurrentLanguage()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $this->assertSame('de', $contentLanguages->current(currentLanguageKey: 'de')->key());
        $this->assertSame('de', $contentLanguages->current()->key());
    }

    public function testCurrentMethodReturnsCurrentLanguageSetOnGivenLanguages()
    {
        $languages = $this->createLanguages();
        $contentLanguages = new ContentLanguages(languages: $languages);

        // set after creating, e.g. by the current language resolver:
        $languages->current(currentLanguageKey: 'de');

        $this->assertSame('de', $contentLanguages->current()->key());
    }

    public function testCurrentMethodChangesCurrentLanguageOfGivenLanguages()
    {
        $languages = $this->createLanguages();
        $contentLanguages = new ContentLanguages(languages: $languages);

        $contentLanguages->current(currentLanguageKey: 'de');

        $this->assertSame('de', $languages->current()->key());
    }

    public function testFirstMethodReturnsFirstLanguage()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $this->assertSame('en', $contentLanguages->first()?->key());
    }

    public function testFirstMethodReturnsNullIfNoLanguages()
    {
        $contentLanguages = new ContentLanguages(languages: new Languages());

        $this->assertNull($contentLanguages->first());
    }

    public function testAllMethodReturnsAllLanguages()
    {
        $languages = $this->createLanguages();
        $contentLanguages = new ContentLanguages(languages: $languages);

        $this->assertSame($languages->all(), $contentLanguages->all());
        $this->assertCount(3, $contentLanguages->all());
    }

    public function testFilterMethodReturnsNewContentLanguages()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $filteredLanguages = $contentLanguages->filter(
            callback: fn (LanguageInterface $language): bool => $language->key() !== 'fr'
        );

        $this->assertInstanceOf(ContentLanguages::class, $filteredLanguages);
        $this->assertNotSame($contentLanguages, $filteredLanguages);
        $this->assertSame(['en', 'de'], $filteredLanguages->column(columnKey: 'key'));
        $this->assertSame(['en', 'de', 'fr'], $contentLanguages->column(columnKey: 'key'));
    }

    public function testFilterMethodKeepsCurrentLanguage()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());
        $contentLanguages->current(currentLanguageKey: 'de');

        $filteredLanguages = $contentLanguages->filter(
            callback: fn (LanguageInterface $language): bool => $language->key() !== 'fr'
        );

        $this->assertSame('de', $filteredLanguages->current()->key());
    }

    public function testMapMethodReturnsNewContentLanguages()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $mappedLanguages = $contentLanguages->map(
            mapper: fn (LanguageInterface $language): LanguageInterface => $language->withName(name: 'Name '.$language->key())
        );

        $this->assertInstanceOf(ContentLanguages::class, $mappedLanguages);
        $this->assertNotSame($contentLanguages, $mappedLanguages);
        $this->assertSame(['Name en', 'Name de', 'Name fr'], $mappedLanguages->column(columnKey: 'name'));
        $this->assertSame(['English', 'Deutsch', 'Français'], $contentLanguages->column(columnKey: 'name'));
    }

    public function testSortMethodReturnsNewContentLanguages()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $sortedLanguages = $contentLanguages->sort(
            callback: fn (LanguageInterface $a, LanguageInterface $b): int => $a->key() <=> $b->key()
        );

        $this->assertInstanceOf(ContentLanguages::class, $sortedLanguages);
        $this->assertNotSame($contentLanguages, $sortedLanguages);
        $this->assertSame(['de', 'en', 'fr'], $sortedLanguages->column(columnKey: 'key'));
        $this->assertSame(['en', 'de', 'fr'], $contentLanguages->column(columnKey: 'key'));
    }

    public function testActiveMethodReturnsNewContentLanguagesWithActiveLanguages()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $activeLanguages = $contentLanguages->active(active: true);

        $this->assertInstanceOf(ContentLanguages::class, $activeLanguages);
        $this->assertNotSame($contentLanguages, $activeLanguages);
        $this->assertSame(['en', 'de'], $activeLanguages->column(columnKey: 'key'));
        $this->assertSame(['en', 'de', 'fr'], $contentLanguages->column(columnKey: 'key'));
    }

    public function testActiveMethodReturnsNewContentLanguagesWithInactiveLanguages()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $inactiveLanguages = $contentLanguages->active(active: false);

        $this->assertInstanceOf(ContentLanguages::class, $inactiveLanguages);
        $this->assertSame(['fr'], $inactiveLanguages->column(columnKey: 'key'));
    }

    public function testDomainMethodReturnsNewContentLanguagesWithDomain()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $domainLanguages = $contentLanguages->domain(domain: 'example.fr');

        $this->assertInstanceOf(ContentLanguages::class, $domainLanguages);
        $this->assertNotSame($contentLanguages, $domainLanguages);
        $this->assertSame(['fr'], $domainLanguages->column(columnKey: 'key'));
        $this->assertSame(['en', 'de', 'fr'], $contentLanguages->column(columnKey: 'key'));
    }

    public function testDomainMethodReturnsNewContentLanguagesWithoutDomain()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $this->assertSame(['en', 'de'], $contentLanguages->domain(domain: null)->column(columnKey: 'key'));
    }

    public function testFallbacksMethodReturnsFallbacks()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $this->assertSame(['de' => 'en'], $contentLanguages->fallbacks(indexKey: 'key'));
        $this->assertSame([2 => 1], $contentLanguages->fallbacks(indexKey: 'id'));
    }

    public function testGetFallbackMethodReturnsFallbackLanguage()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $this->assertSame('en', $contentLanguages->getFallback(languageKey: 'de')->key());
    }

    public function testGetFallbackMethodReturnsDefaultLanguageIfNoFallback()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $this->assertSame('en', $contentLanguages->getFallback(languageKey: 'fr')->key());
    }

    public function testGetIteratorMethodIteratesLanguages()
    {
        $contentLanguages = new ContentLanguages(languages: $this->createLanguages());

        $keys = [];

        foreach ($contentLanguages as $language) {
            $keys[] = $language->key();
        }

        $this->assertSame(['en', 'de', 'fr'], $keys);
    }
}