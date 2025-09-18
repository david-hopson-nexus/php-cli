<?php

/*
 * This file is part of the PHP-CLI package.
 *
 * (c) Jitendra Adhikari <jiten.adhikary@gmail.com>
 *     <https://github.com/adhocore>
 *
 * Licensed under MIT license.
 */

namespace Ahc\Cli\Output;

/**
 * Simple Progress Bar for 0.9.1 compatibility
 */
class ProgressBar
{
    protected $total = 0;
    protected $current = 0;
    protected $width = 50;
    protected $writer;
    protected $cursor;
    protected $indeterminate = false;
    protected $spinnerPos = 0;
    protected $spinnerChars = ['|', '/', '-', '\\'];

        public function __construct(?int $total = null, ?Writer $writer = null)
    {
        if ($total !== null) {
            $this->total = $total;
        } else {
            $this->indeterminate = true;
        }

        $this->writer = $writer ?: new Writer();
        $this->cursor = new Cursor();
    }

    public function total(int $total)
    {
        $this->total = $total;
        $this->indeterminate = false;
        return $this;
    }

    public function advance(int $step = 1)
    {
        if ($this->indeterminate) {
            $this->spinnerPos = ($this->spinnerPos + 1) % count($this->spinnerChars);
        } else {
            $this->current = min($this->current + $step, $this->total);
        }
        $this->display();
        return $this;
    }

    public function current(int $current)
    {
        $this->current = min($current, $this->total);
        $this->display();
        return $this;
    }

    public function finish()
    {
        $this->current = $this->total;
        $this->display();
        $this->writer->line('');
        return $this;
    }

        protected function display()
    {
        if ($this->indeterminate) {
            $spinner = $this->spinnerChars[$this->spinnerPos];
            $output = sprintf("\r%s Working...", $spinner);
        } else {
            if ($this->total <= 0) {
                return;
            }

            $percent = ($this->current / $this->total) * 100;
            $filled = (int) (($this->current / $this->total) * $this->width);
            $empty = $this->width - $filled;

            $bar = str_repeat('=', $filled) . str_repeat('-', $empty);
            $output = sprintf("\r[%s] %d%% (%d/%d)", $bar, $percent, $this->current, $this->total);
        }

        $this->writer->raw($output);
    }
}
