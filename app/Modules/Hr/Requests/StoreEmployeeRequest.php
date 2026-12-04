<?php

declare(strict_types=1);

namespace App\Modules\Hr\Requests;

use App\Shared\Enums\EmployeeRoleType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Les autorisations fines seront gérées par les Policies
    }

    public function rules(): array
    {
        $employeeUuid = $this->route('uuid');

        return [
            'department_uuid' => ['nullable', 'uuid', 'exists:departments,uuid'],
            'employee_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('employees', 'employee_number')->ignore($employeeUuid, 'uuid'),
            ],
            'fname' => ['required', 'string', 'max:100'],
            'lname' => ['required', 'string', 'max:100'],
            'role_type' => ['required', new Enum(EmployeeRoleType::class)],
            'specialization' => ['nullable', 'string', 'max:255'],
            'license_number' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'dob' => ['nullable', 'date'],
            'hire_date' => ['nullable', 'date'],
            'termination_date' => ['nullable', 'date', 'after_or_equal:hire_date'],
            'photo_path' => ['nullable', 'string', 'max:500'],
            'signature_path' => ['nullable', 'string', 'max:500'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
