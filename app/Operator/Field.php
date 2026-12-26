<?php

namespace App\Operator;

class Field
{
    public string $type = 'text';

    public array $rules = ['nullable'];

    public array $options = [];

    public ?string $help = null;

    public bool $wide = false;

    public function __construct(public string $name, public string $label) {}

    public static function make(string $name, string $label): self
    {
        return new self($name, $label);
    }

    public function type(string $type): self
    {
        $this->type = $type;
        $this->wide = $this->wide || in_array($type, ['textarea', 'rich', 'image', 'images', 'file', 'steps'], true);
        $this->rules = array_merge($this->rules, match ($type) {
            'text' => ['string', 'max:255'],
            'textarea' => ['string', 'max:5000'],
            'rich' => ['string', 'max:60000'],
            'number' => ['integer', 'min:0'],
            'date', 'datetime' => ['date'],
            'email' => ['email', 'max:255'],
            'url' => ['url:http,https', 'max:255'],
            'image' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'file' => ['file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx', 'max:10240'],
            'checkbox' => ['boolean'],
            'images', 'steps' => ['array', 'max:30'],
            default => [],
        });

        return $this;
    }

    public function required(): self
    {
        $this->rules = array_values(array_diff($this->rules, ['nullable']));
        array_unshift($this->rules, 'required');

        return $this;
    }

    public function rule(mixed ...$rules): self
    {
        $this->rules = array_merge($this->rules, $rules);

        return $this;
    }

    public function options(array $options): self
    {
        if (array_is_list($options)) {
            $options = array_combine($options, $options);
        }
        $this->options = $options;
        $this->type = 'select';
        $this->rules[] = 'in:'.implode(',', array_keys($options));

        return $this;
    }

    public function help(string $help): self
    {
        $this->help = $help;

        return $this;
    }

    public function wide(): self
    {
        $this->wide = true;

        return $this;
    }
}
