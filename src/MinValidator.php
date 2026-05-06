<?php

namespace Practice\Validation;

class MinValidator extends AbstractValidator
{
    protected string $message = 'Минимальная длина поля :field - :min символов';

    public function rule(): bool
    {
        $min = (int)($this->args[0] ?? 0);

        return strlen((string)$this->value) >= $min;
    }
}
