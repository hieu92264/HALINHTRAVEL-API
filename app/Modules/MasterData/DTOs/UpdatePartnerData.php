<?php

namespace App\Modules\MasterData\DTOs;

use App\Shared\Enums\PartnerTypeEnum;

readonly class UpdatePartnerData
{
    /** @param list<string> $provided */
    public function __construct(
        public ?PartnerTypeEnum $type,
        public ?string $name,
        public ?string $phone,
        public ?string $cccd,
        public ?string $address,
        public ?string $opening_balance,
        public ?bool $is_active,
        public array $provided = [],
    ) {}

    /** @return array<string, string|bool|null> */
    public function toArray(): array
    {
        $data = [
            'type' => $this->type?->value,
            'name' => $this->name,
            'phone' => $this->phone,
            'cccd' => $this->cccd,
            'address' => $this->address,
            'opening_balance' => $this->opening_balance,
            'is_active' => $this->is_active,
        ];

        return array_intersect_key($data, array_flip($this->provided));
    }
}
