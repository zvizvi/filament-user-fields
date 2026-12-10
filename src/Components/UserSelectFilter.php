<?php

namespace Zvizvi\UserFields\Components;

use Filament\Forms\Components\Select;
use Filament\Tables\Filters\Indicator;
use Filament\Tables\Filters\SelectFilter;

class UserSelectFilter extends SelectFilter
{
    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->getOptionLabelFromRecordUsing(fn ($record) => trim(view('user-fields::user-avatar-option', ['user' => $record])->render()))
            ->modifyFormFieldUsing(fn (Select $select) => $select->allowHtml());
    }

    /**
     * Since Filament 4.x / 5.10, a relationship filter takes its indicator
     * label from the select's option labels. Ours are avatar markup, and the
     * indicator escapes its label, so the chip would show raw HTML. Reduce each
     * markup label to its text: the users' names.
     *
     * @return array<Indicator>
     */
    public function getIndicators(): array
    {
        return array_map(
            function (Indicator $indicator): Indicator {
                $label = $indicator->getLabel();

                if (is_string($label) && str_contains($label, '<')) {
                    $indicator->label(static::toPlainText($label));
                }

                return $indicator;
            },
            parent::getIndicators(),
        );
    }

    protected static function toPlainText(string $html): string
    {
        $html = preg_replace('/>\s+</u', '><', $html) ?? $html;
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
    }
}
