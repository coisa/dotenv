<?php

declare(strict_types=1);

/**
 * This file is part of coisa/dotenv.
 *
 * This source file is subject to the license that is bundled
 * with this source code in the file LICENSE.
 *
 * @link      https://github.com/coisa/dotenv
 * @copyright Copyright (c) 2021-2024 Felipe Sayão Lobato Abreu <github@felipeabreu.com.br>
 * @license   https://opensource.org/licenses/MIT MIT License
 */

namespace CoiSA\Dotenv;

use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @coversNothing
 */
final class AutoloadTest extends TestCase
{
    public function testAutoloadWillLoadDotEnvFile(): void
    {
        self::assertNotNull(getenv('DOTENV_FILE'));
    }

    /**
     * @runInSeparateProcess
     */
    public function testConsumerFileSelection(): void
    {
        $root = sys_get_temp_dir() . '/dotenv-' . bin2hex(random_bytes(8));
        $config = $root . '/vendor/coisa/dotenv/config';
        mkdir($config, 0o700, true);
        copy(\dirname(__DIR__) . '/config/autoload.php', $config . '/autoload.php');

        try {
            foreach (['none' => false, 'dist' => 'dist', 'base' => 'base', 'both' => 'base'] as $case => $value) {
                $key = 'DOTENV_FIXTURE_' . strtoupper($case);
                if ('dist' === $case || 'both' === $case) {
                    file_put_contents($root . '/.env.dist', $key . '=dist');
                }
                if ('base' === $case || 'both' === $case) {
                    file_put_contents($root . '/.env', $key . '=base');
                }

                require $config . '/autoload.php';
                self::assertSame($value, getenv($key));
                foreach (glob($root . '/.env*') as $file) {
                    unlink($file);
                }
            }
        } finally {
            unlink($config . '/autoload.php');
            foreach (glob($root . '/.env*') as $file) {
                unlink($file);
            }
            for ($dir = $config; $dir !== \dirname($root); $dir = \dirname($dir)) {
                rmdir($dir);
            }
        }
    }

    public function testAutoloadWillLoadDotEnvLocalFile(): void
    {
        self::assertNotNull(getenv('DOTENV_LOCAL_FILE'));
    }

    public function testAutoloadWillLoadDotEnvDevFile(): void
    {
        self::assertNotNull(getenv('DOTENV_PHPUNIT_FILE'));
    }

    public function testAutoloadWillLoadDotEnvDevLocalFile(): void
    {
        self::assertNotNull(getenv('DOTENV_PHPUNIT_LOCAL_FILE'));
    }
}
