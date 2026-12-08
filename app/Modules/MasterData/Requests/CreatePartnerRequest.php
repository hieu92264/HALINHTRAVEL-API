<?php

namespace App\Modules\MasterData\Requests;

use App\Modules\MasterData\DTOs\CreatePartnerData;
use App\Shared\Enums\PartnerTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreatePartnerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['sometimes', Rule::enum(PartnerTypeEnum::class)],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'cccd' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'opening_balance' => ['sometimes', 'decimal:0,2'],
        ];
    }

    public function attributes(): array
    {
        return [
            'type' => 'loại đối tác',
            'name' => 'tên đối tác',
            'phone' => 'số điện thoại',
            'cccd' => 'CCCD',
            'address' => 'địa chỉ',
            'opening_balance' => 'công nợ đầu kỳ',
        ];
    }

    public function toDTO(): CreatePartnerData
    {
        $data = $this->validated();

        return new CreatePartnerData(
            type: array_key_exists('type', $data) ? PartnerTypeEnum::from($data['type']) : PartnerTypeEnum::OTHER,
            name: $data['name'],
            phone: $data['phone'] ?? null,
            cccd: $data['cccd'] ?? null,
            address: $data['address'] ?? null,
            opening_balance: (string) ($data['opening_balance'] ?? '0'),
        );
    }
}
