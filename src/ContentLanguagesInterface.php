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

use Tobento\Service\Language\LanguagesInterface;

/**
 * ContentLanguagesInterface
 *
 * The languages of the content, used by repositories and apps for
 * storing and reading content per language, e.g. a title per language.
 * The current language is used for reading single values, all languages
 * for storing and reading the values of all languages.
 *
 * Usually the languages of the default area. Apps with separate
 * content languages, e.g. a backend app, define the content area.
 */
interface ContentLanguagesInterface extends LanguagesInterface
{
    //
}