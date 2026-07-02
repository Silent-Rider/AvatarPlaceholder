<?php

namespace SilentRider\AvatarPlaceholder\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AvatarPlaceholder extends Component
{
    public string $name;
    public string $initials;
    public string $backgroundColor;

    public function __construct(string $name = '', ?int $lettersCount = null)
    {
        $this->name = trim($name);
        $lettersCount = $lettersCount ?? config('avatar-placeholder.letters_count');

        $this->initials = collect(explode(' ', $this->name))
            ->filter()
            ->map(fn($word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->take($lettersCount)
            ->implode('') ?: '?';

        $colors = config('avatar-placeholder.colors');

        $hash = abs(crc32($this->name));
        $this->backgroundColor = $colors[$hash % count($colors)];
    }

    public function render(): View|Closure|string
    {
        return view('avatar-placeholder::avatar-placeholder');
    }
}
