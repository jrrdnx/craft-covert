<?php

declare(strict_types=1);

namespace jrrdnx\covert\fields;

use CraftCms\Cms\Element\Contracts\ElementInterface;
use CraftCms\Cms\Field\Conditions\TextFieldConditionRule;
use CraftCms\Cms\Field\Field;
use CraftCms\Cms\Support\Str;
use Illuminate\Support\Facades\DB;
use Override;
use function CraftCms\Cms\t;
use function CraftCms\Cms\template;

class Covert extends Field
{
    public bool $showValue = false;
    public string $uiMode = 'normal';
    public ?string $placeholder = null;
    public bool $code = false;

    #[Override]
    public static function displayName(): string
    {
        return t('Covert');
    }

    #[Override]
    public static function phpType(): string
    {
        return 'string|null';
    }

    #[Override]
    public static function icon(): string
    {
        return dirname(__DIR__) . '/icon-mask.svg';
    }

    public function __construct(array $config = [])
    {
        parent::__construct($config);

        if (isset($this->placeholder)) {
            $this->placeholder = Str::shortcodesToEmoji($this->placeholder);
        }
    }

    #[Override]
    public function getSettings(): array
    {
        $settings = parent::getSettings();
        if (isset($settings['placeholder']) && !DB::supportsMb4()) {
            $settings['placeholder'] = Str::emojiToShortcodes($settings['placeholder']);
        }
        return $settings;
    }

    public function getSettingsHtml(): string
    {
        return $this->settingsHtml(false);
    }

    #[Override]
    public function getReadOnlySettingsHtml(): string
    {
        return $this->settingsHtml(true);
    }

    private function settingsHtml(bool $readOnly): string
    {
        return template('covert/fieldtypes/settings', [
            'field' => $this,
            'readOnly' => $readOnly,
        ]);
    }

    #[Override]
    public function normalizeValue(mixed $value, ?ElementInterface $element): mixed
    {
        if ($value && str_starts_with((string) $value, 'base64:')) {
            try {
                return Str::decdec((string) $value);
            } catch (\Throwable) {
                // Return the raw value if decryption fails (e.g. mismatched security key)
                return $value;
            }
        }
        return $value;
    }

    #[Override]
    protected function inputHtml(mixed $value, ?ElementInterface $element, bool $inline): string
    {
        return $this->_inputHtml($value, $element, false);
    }

    #[Override]
    public function getStaticHtml(mixed $value, ElementInterface $element): string
    {
        return $this->_inputHtml($value, $element, true);
    }

    private function _inputHtml(mixed $value, ?ElementInterface $element, bool $static): string
    {
        return template('covert/fieldtypes/input', [
            'name' => $this->handle,
            'value' => $value,
            'field' => $this,
            'placeholder' => $this->placeholder !== null ? t(Str::unescapeShortcodes($this->placeholder), category: 'site') : null,
            'orientation' => $this->getOrientation($element),
            'disabled' => $static,
        ]);
    }

    #[Override]
    public function serializeValue(mixed $value, ?ElementInterface $element): mixed
    {
        if ($value && !str_starts_with((string) $value, 'base64:')) {
            return Str::encenc((string) $value);
        }
        return $value;
    }

    #[Override]
    public function getElementRules(ElementInterface $element): array
    {
        return ['string'];
    }

    public function getElementConditionRuleType(): string
    {
        return TextFieldConditionRule::class;
    }

    #[Override]
    public function getPreviewHtml(mixed $value, ElementInterface $element): string
    {
        return '';
    }

    #[Override]
    public function previewPlaceholderHtml(mixed $value, ?ElementInterface $element): string
    {
        return '';
    }
}
