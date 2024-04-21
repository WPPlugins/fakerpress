<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 * Modified by bordoni on 20-April-2024 using Strauss.
 * @see https://github.com/BrianHenryIE/strauss
 */

if (\PHP_VERSION_ID < 80000 && extension_loaded('tokenizer')) {
    class FakerPress_ThirdParty_PhpToken extends FakerPress\ThirdParty\Symfony\Polyfill\Php80\PhpToken
    {
    }
}
