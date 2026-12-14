<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CallbackQrisRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'originalReferenceNo'           => ['required', 'string'],
            'originalPartnerReferenceNo'    => ['required', 'string'],
            'latestTransactionStatus'       => ['required', 'string'],
            'amount'                        => ['required', 'array'],
            'amount.value'                  => ['required', 'string'],
            'amount.currency'               => ['required', 'string'],
            'additionalInfo'                => ['required', 'array'],
            'additionalInfo.channel'        => ['required', 'string'],
            'additionalInfo.contractId'     => ['required', 'string'],
            'additionalInfo.brandName'      => ['required', 'string'],
            'additionalInfo.rrn'            => ['required', 'string'],
            'additionalInfo.buyerRef'       => ['required', 'string'],
            'additionalInfo.terminalId'     => ['required', 'string'],
        ];
    }
}
