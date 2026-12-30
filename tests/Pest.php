<?php
// Pest bootstrap — dormant until pestphp/pest is added to require-dev (PHPUnit remains the runner;
// existing *Test.php classes keep running under both). See docs P04-T010.
use Tests\TestCase;
uses(TestCase::class)->in('Feature');
