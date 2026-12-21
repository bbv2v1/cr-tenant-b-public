<?php

declare(strict_types=1);

namespace OutsideFixture;

final class OutsideGreeting
{
    public function forName(string $name): string
    {
        return sprintf('Hello from an outside contribution, %s!', $name);
    }
}
