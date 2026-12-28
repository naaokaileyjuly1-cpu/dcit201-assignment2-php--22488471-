//Okantey Naa Okailey - 22488471 Q4-Abstraction
<?php

declare(strict_types=1);

trait Timestampable
{
    protected function stamp(string $date): string
    {
        return sprintf('Generated on %s', $date);
    }
}
