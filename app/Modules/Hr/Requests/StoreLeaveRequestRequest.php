<?php

declare(strict_types=1);

namespace App\Modules\Hr\Requests;

use App\Shared\Enums\LeaveType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreLeaveRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_uuid' => ['required', 'uuid', 'exists:employees,uuid'],
            'type' => ['required', new Enum(LeaveType::class)],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'days_count' => ['nullable', 'integer', 'min:1'],
            'reason' => ['nullable', 'string'],
        ];
    }
}
