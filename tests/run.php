<?php

declare(strict_types=1);

/**
 * Petyar test runner (zero dependency).
 *
 * Usage: php tests/run.php [--filter=Substring]
 */

require __DIR__ . '/Support/bootstrap.php';

use Tests\Support\AssertionFailed;
use Tests\Support\TestCase;

$filter = null;

foreach (array_slice($_SERVER['argv'] ?? [], 1) as $argument) {
    if (str_starts_with($argument, '--filter=')) {
        $filter = substr($argument, 9);
    }
}

$files = array_merge(
    glob(__DIR__ . '/Unit/*Test.php') ?: [],
    glob(__DIR__ . '/Feature/*Test.php') ?: []
);
sort($files);

/** @var array<int,array{class:class-string,method:string}> $tests */
$tests = [];

foreach ($files as $file) {
    $declaredBefore = get_declared_classes();
    require_once $file;
    $newClasses = array_diff(get_declared_classes(), $declaredBefore);

    foreach ($newClasses as $class) {
        if (!is_subclass_of($class, TestCase::class)) {
            continue;
        }

        $reflection = new ReflectionClass($class);
        if ($reflection->isAbstract()) {
            continue;
        }

        foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            if (!str_starts_with($method->getName(), 'test')) {
                continue;
            }

            if ($filter !== null && stripos($class . '::' . $method->getName(), $filter) === false) {
                continue;
            }

            $tests[] = ['class' => $class, 'method' => $method->getName()];
        }
    }
}

echo "TAP version 13\n";
$passed = 0;
$failed = 0;
$assertions = 0;
$started = microtime(true);
$number = 0;

foreach ($tests as $test) {
    $number++;
    /** @var TestCase $instance */
    $instance = new $test['class']();

    try {
        $instance->setUp();
        $instance->{$test['method']}();
        $instance->tearDown();

        echo 'ok ' . $number . ' - ' . $test['class'] . '::' . $test['method'] . "\n";
        $passed++;
    } catch (AssertionFailed $e) {
        $failed++;
        echo 'not ok ' . $number . ' - ' . $test['class'] . '::' . $test['method'] . "\n";
        echo '  ---' . "\n";
        echo '  message: ' . str_replace("\n", ' ', $e->getMessage()) . "\n";
        echo '  at: ' . $e->getFile() . ':' . $e->getLine() . "\n";
        echo '  ...' . "\n";
        try {
            $instance->tearDown();
        } catch (Throwable) {
        }
    } catch (Throwable $e) {
        $failed++;
        echo 'not ok ' . $number . ' - ' . $test['class'] . '::' . $test['method'] . "\n";
        echo '  ---' . "\n";
        echo '  message: ' . get_class($e) . ': ' . str_replace("\n", ' ', $e->getMessage()) . "\n";
        echo '  at: ' . $e->getFile() . ':' . $e->getLine() . "\n";
        echo '  trace: ' . str_replace("\n", ' | ', mb_substr($e->getTraceAsString(), 0, 800)) . "\n";
        echo '  ...' . "\n";
        try {
            $instance->tearDown();
        } catch (Throwable) {
        }
    }

    $assertions += $instance->assertions;
}

echo '1..' . count($tests) . "\n";
printf(
    "# Tests: %d passed, %d failed, %d total in %.2fs\n",
    $passed,
    $failed,
    count($tests),
    microtime(true) - $started
);
echo '# Assertions: ' . $assertions . "\n";

exit($failed === 0 ? 0 : 1);
