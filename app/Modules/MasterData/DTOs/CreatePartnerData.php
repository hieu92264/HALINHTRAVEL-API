<?php

namespace App\Modules\MasterData\DTOs;

use App\Shared\Enums\PartnerTypeEnum;

readonly class CreatePartnerData
{
    public function __construct(
        public PartnerTypeEnum $type,
        public string $name,
        public ?string $phone,
        public ?string $cccd,
        public ?string $address,
        public string $opening_balance,
    ) {}

    /** @return array<string, string|null> */
    public function toArray(): array
    {
        return [
            'type' => $this->type->value,
            'name' => $this->name,
            'phone' => $this->phone,
            'cccd' => $this->cccd,
            'address' => $this->address,
            'opening_balance' => $this->opening_balance,
        ];
    }
}
