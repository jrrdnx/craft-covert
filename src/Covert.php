<?php

namespace jrrdnx\covert;

use Craft;

use craft\base\Element;
use craft\base\Plugin;
use craft\elements\Entry;
use craft\events\ModelEvent;
use craft\events\RegisterComponentTypesEvent;
use craft\events\RegisterTemplateRootsEvent;
use craft\helpers\StringHelper;
use craft\services\Fields;
use craft\web\View;
use jrrdnx\covert\fields\Covert as CovertField;
use yii\base\Event;

class Covert extends Plugin
{
    public static $plugin;

    public function init()
    {
        // Set the controllerNamespace based on whether this is a console or web request
        if (Craft::$app->getRequest()->getIsConsoleRequest()) {
            $this->controllerNamespace = 'jrrdnx\\console\\controllers';
        } else {
            $this->controllerNamespace = 'jrrdnx\\controllers';
        }

        parent::init();
        self::$plugin = $this;

        // Register template root
        Event::on(
            View::class,
            View::EVENT_REGISTER_CP_TEMPLATE_ROOTS,
            function(RegisterTemplateRootsEvent $event) {
                $event->roots[$this->id] = __DIR__ . '/templates';
            }
        );

        // Register fieldtype with Craft
        Event::on(
            Fields::class,
            Fields::EVENT_REGISTER_FIELD_TYPES,
            function(RegisterComponentTypesEvent $event) {
                $event->types[] = CovertField::class;
            }
        );

        // Encrypt field value before saving, if populated and not already encrypted
        Event::on(
            Entry::class,
            Element::EVENT_BEFORE_SAVE,
            function(ModelEvent $event) {
                $entry = $event->sender;

                foreach ($entry->getFieldLayout()->getCustomFields() as $field) {
                    if ($field instanceof CovertField) {
                        // Encrypt and base64-encode if not already
                        if ($entry->getFieldValue($field->handle) && strncmp($entry->getFieldValue($field->handle), 'base64:', 7) !== 0) {
                            $entry->setFieldValue($field->handle, StringHelper::encenc((string)$entry->getFieldValue($field->handle)));
                        }
                    }
                }
            }
        );
    }
}
