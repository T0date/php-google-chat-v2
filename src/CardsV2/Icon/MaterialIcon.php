<?php

declare(strict_types=1);

namespace T0date\GoogleChat\CardsV2\Icon;

class MaterialIcon extends Icon
{
    public function __construct(
        private readonly string $name,
        private readonly ?bool $fill = null,
        private readonly ?int $weight = null,
        private readonly ?int $grade = null,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $materialIcon = [
            'name' => $this->name,
        ];

        if ($this->fill !== null) {
            $materialIcon['fill'] = $this->fill;
        }

        if ($this->weight !== null) {
            $materialIcon['weight'] = $this->weight;
        }

        if ($this->grade !== null) {
            $materialIcon['grade'] = $this->grade;
        }

        return $this->withCommonFields([
            'materialIcon' => $materialIcon,
        ]);
    }
}
