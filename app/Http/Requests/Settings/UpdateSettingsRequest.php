<?php

namespace App\Http\Requests\Settings;

use App\Enums\User\LandingPage;
use App\Enums\User\NavLayout;
use App\Enums\User\SkipInterval;
use App\Enums\User\SubtitleSize;
use App\Enums\User\UiFont;
use App\Enums\User\UiScale;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'content'               => ['sometimes', 'array'],
            'content.region'        => ['sometimes', 'string', 'max:8'],
            'content.language'      => ['sometimes', 'string', 'max:12'],
            'content.include_adult' => ['sometimes', 'boolean'],

            'appearance'                => ['sometimes', 'array'],
            'appearance.ui_font'        => ['sometimes', Rule::enum(UiFont::class)],
            'appearance.ui_scale'       => ['sometimes', Rule::enum(UiScale::class)],
            'appearance.reduced_motion' => ['sometimes', 'boolean'],
            'appearance.nav_layout'     => ['sometimes', Rule::enum(NavLayout::class)],

            'experience'                   => ['sometimes', 'array'],
            'experience.default_landing'   => ['sometimes', Rule::enum(LandingPage::class)],
            'experience.autoplay_trailers' => ['sometimes', 'boolean'],

            'player'                           => ['sometimes', 'array'],
            'player.default_subtitle_language' => ['sometimes', 'nullable', 'string', 'max:8'],
            'player.default_audio_language'    => ['sometimes', 'nullable', 'string', 'max:8'],
            'player.autoplay_next_episode'     => ['sometimes', 'boolean'],
            'player.subtitle_size'             => ['sometimes', Rule::enum(SubtitleSize::class)],
            'player.skip_interval_seconds'     => ['sometimes', Rule::enum(SkipInterval::class)],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->input('content.include_adult') !== true) {
                return;
            }

            $birthDate = $this->user()->birth_date?->format('Y-m-d');
            $isAdult = $birthDate !== null && Carbon::parse($birthDate)->age >= 18;

            if (! $isAdult) {
                $validator->errors()->add(
                    'content.include_adult',
                    'You must be at least 18 years old to enable adult content.',
                );
            }
        });
    }
}
