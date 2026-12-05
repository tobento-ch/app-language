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

namespace Tobento\App\Language;

use Generator;
use Tobento\Service\Language\LanguageException;
use Tobento\Service\Language\LanguageInterface;
use Tobento\Service\Language\LanguagesInterface;

/**
 * ContentLanguages
 *
 * The content languages, delegating to the given languages. The languages
 * are not copied, so the current language stays the one of the given
 * languages, e.g. set by the current language resolver.
 */
final class ContentLanguages implements ContentLanguagesInterface
{
    /**
     * Create a new ContentLanguages.
     *
     * @param LanguagesInterface $languages
     */
    public function __construct(
        private LanguagesInterface $languages,
    ) {}

    /**
     * Returns the languages delegated to.
     *
     * @return LanguagesInterface
     */
    public function languages(): LanguagesInterface
    {
        return $this->languages;
    }

    /**
     * Returns true if language exist, otherwise false.
     *
     * @param string|int $languageKey The language key, locale or id. (case-insensitive)
     * @return bool
     */
    public function has(string|int $languageKey): bool
    {
        return $this->languages->has($languageKey);
    }

    /**
     * Returns a language by the specified parameters.
     *
     * @param string|int $languageKey The language key, locale, slug or id. (case-insensitive)
     * @param bool $fallback If language does not exist, it gets the fallback if set to true.
     * @return null|LanguageInterface
     */
    public function get(string|int $languageKey, bool $fallback = true): null|LanguageInterface
    {
        return $this->languages->get($languageKey, $fallback);
    }

    /**
     * Gets language column.
     *
     * @param string $columnKey
     * @param null|string $indexKey
     * @return array
     */
    public function column(string $columnKey = 'locale', null|string $indexKey = null): array
    {
        return $this->languages->column($columnKey, $indexKey);
    }

    /**
     * Returns the default language.
     *
     * @return LanguageInterface
     * @throws LanguageException If no default language is found.
     */
    public function default(): LanguageInterface
    {
        return $this->languages->default();
    }

    /**
     * Returns the current language.
     *
     * @param null|string|int $currentLanguageKey (case-insensitive) If set it changes the current language.
     * @return LanguageInterface
     */
    public function current(null|string|int $currentLanguageKey = null): LanguageInterface
    {
        return $this->languages->current($currentLanguageKey);
    }

    /**
     * Returns the first language.
     *
     * @return null|LanguageInterface
     */
    public function first(): null|LanguageInterface
    {
        return $this->languages->first();
    }

    /**
     * Returns all languages.
     *
     * @return array<int, LanguageInterface>
     */
    public function all(): array
    {
        return $this->languages->all();
    }

    /**
     * Returns a new instance with the filtered languages.
     *
     * @param callable $callback
     * @return static
     */
    public function filter(callable $callback): static
    {
        return new self($this->languages->filter($callback));
    }

    /**
     * Returns a new instance with the mapped languages.
     *
     * @param callable $mapper
     * @return static
     */
    public function map(callable $mapper): static
    {
        return new self($this->languages->map($mapper));
    }

    /**
     * Returns a new instance with the languages sorted.
     *
     * @param callable $callback
     * @return static
     */
    public function sort(callable $callback): static
    {
        return new self($this->languages->sort($callback));
    }

    /**
     * Returns a new instance with the active or inactive languages.
     *
     * @param bool $active
     * @return static
     */
    public function active(bool $active = true): static
    {
        return new self($this->languages->active($active));
    }

    /**
     * Returns a new instance with the specified domain filtered.
     *
     * @param null|string $domain
     * @return static
     */
    public function domain(null|string $domain): static
    {
        return new self($this->languages->domain($domain));
    }

    /**
     * Returns the fallbacks.
     *
     * @param string $indexKey The key to get set.
     * @return array The fallbacks.
     */
    public function fallbacks(string $indexKey = 'locale'): array
    {
        return $this->languages->fallbacks($indexKey);
    }

    /**
     * Returns the fallback language for the given language key.
     *
     * @param string|int $languageKey The language key, locale, slug or id.
     * @return LanguageInterface
     */
    public function getFallback(string|int $languageKey): LanguageInterface
    {
        return $this->languages->getFallback($languageKey);
    }

    /**
     * Returns the iterator.
     *
     * @return Generator<int, LanguageInterface>
     */
    public function getIterator(): Generator
    {
        yield from $this->languages;
    }
}