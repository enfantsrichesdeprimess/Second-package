<?php

namespace Practice\Validation;

class DateValidator extends AbstractValidator
{
    protected string $message = 'Поле :field должно быть корректной датой';

    public function rule(): bool
    {
        if (empty($this->value)) {
            return false;
        }

        $date = \DateTime::createFromFormat('Y-m-d', $this->value);

        return $date && $date->format('Y-m-d') === $this->value;
    }
}
