<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;

final class ProjectQuote
{
    public const FIELDS = [
        'country', 'province', 'district', 'service', 'sector', 'project_type', 'location',
        'area', 'volume', 'temperature', 'capacity', 'start_date',
    ];

    public const TYPES = ['new_facility', 'renovation', 'expansion', 'equipment', 'other'];

    public static function rules(Site $site): array
    {
        return [
            'country' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'service' => ['nullable', 'string', Rule::in($site->records('service')->pluck('slug')->all())],
            'sector' => ['nullable', 'string', 'max:120'],
            'project_type' => ['nullable', Rule::in(self::TYPES)],
            'location' => ['nullable', 'string', 'max:255'],
            'area' => ['nullable', 'numeric', 'gt:0', 'max:100000000'],
            'volume' => ['nullable', 'numeric', 'gt:0', 'max:1000000000'],
            'temperature' => ['nullable', 'string', 'max:40'],
            'capacity' => ['nullable', 'string', 'max:80'],
            'start_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:1900-01-01', 'before:2100-01-01'],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => [
                'bail', 'required', 'file', 'max:10240',
                function (string $attribute, UploadedFile $file, \Closure $fail) use ($site): void {
                    if (! ProjectDocuments::accepts($file)) {
                        $fail($site->text('quote_invalid_document'));
                    }
                },
            ],
        ];
    }
}
