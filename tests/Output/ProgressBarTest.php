<?php

namespace Ahc\Cli\Test\Output;

use Ahc\Cli\Output\ProgressBar;
use Ahc\Cli\Test\CliTestCase;

class ProgressBarTest extends CliTestCase
{
    public function test_progress_bar()
    {
        $progressBar = new ProgressBar(10);

        $progressBar->advance(5);
        $progressBar->finish();

        $this->assertContains('50%', $this->buffer());
        $this->assertContains('100%', $this->buffer());
    }

    public function test_progress_bar_current()
    {
        $progressBar = new ProgressBar(20);

        $progressBar->current(10);

        $this->assertContains('50%', $this->buffer());
    }

        public function test_progress_bar_total()
    {
        $progressBar = new ProgressBar();
        $progressBar->total(5);

        $progressBar->advance(3);

        $this->assertContains('60%', $this->buffer());
    }

    public function test_indeterminate_progress()
    {
        $progressBar = new ProgressBar(); // No total = indeterminate

        $progressBar->advance();
        $progressBar->advance();

        $this->assertContains('Working...', $this->buffer());
    }
}
