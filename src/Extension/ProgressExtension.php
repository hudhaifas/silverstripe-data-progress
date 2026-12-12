<?php

use SilverStripe\Core\Extension;
use SilverStripe\Forms\FormField;
use SilverStripe\View\Requirements;

/**
 *
 * @author Hudhaifa Shatnawi <hudhaifa.shatnawi@gmail.com>
 * @version 1.0, Apr 27, 2018 - 10:27:12 AM
 */
class ProgressExtension
        extends Extension {

    protected static $cache_progress = [];
    protected static $cache_fields = [];

    public function getProgress() {
        $cachedProgress = self::cache_progress_check($this->owner->ClassName, $this->owner->ID);
        if (isset($cachedProgress)) {
            return $cachedProgress;
        }

        $fields = $this->getImportantFields();

        if (!$fields) {
            return;
        }

        $total = count($fields);
        $done = 0;
        $incomplete = [];
        foreach ($fields as $fieldName => $specOrName) {
            if ($this->IsNotCompletedField($fieldName, $specOrName)) {
                $incomplete[] = $fieldName;
            } else {
                $done++;
            }
        }

        $result = [
            "ObjectID" => "id{$this->owner->ID}",
            "Done" => $done,
            "Total" => $total,
            "Percentage" => ($done / $total) * 100,
            "Percent" => (int) round(($done / $total) * 100),
            "Incomplete" => $incomplete,
            "IsCompleted" => ($done == $total),
        ];

        return self::cache_progress_check($this->owner->ClassName, $this->owner->ID, $result);
    }

    public function IsNotCompleted() {
        $data = $this->getProgress();

        if ($data && !$data['IsCompleted']) {
            return true;
        }
    }

    public function getProgressBar() {
        $data = $this->getProgress();

        if ($data) {
            // grows from empty once, and stays still for anyone who asks for less motion
            Requirements::customCSS(
                    '@keyframes data-progress-grow { from { width: 0; } }'
                    . ' .data-progress-bar { animation: data-progress-grow .8s ease-out; }'
                    . ' @media (prefers-reduced-motion: reduce) { .data-progress-bar { animation: none; } }',
                    'data-progress'
            );

            return $this->owner
                            ->customise($data)
                            ->renderWith('Includes/Progress');
        }
    }

    public function getImportantItems() {
        $items = [];
        $fields = $this->getImportantFields();

        if (!$fields) {
            return;
        }

        foreach ($fields as $fieldName => $specOrName) {
            if ($this->IsNotCompletedField($fieldName, $specOrName)) {
                // a field listed without a form field class is scaffolded from its db type
                $fieldObject = is_a($specOrName, FormField::class, true)
                        ? new $specOrName($fieldName)
                        : $this->owner->dbObject($fieldName)?->scaffoldFormField();

                // Allow fields to opt-out of scaffolding
                if (!$fieldObject) {
                    continue;
                }

                $fieldObject->setTitle($this->owner->fieldLabel($fieldName));
                $fieldObject->setValue($this->owner->$fieldName);

                $items[] = $fieldObject;
            }
        }

        return $items;
    }

    public function onAfterWrite() {
        self::clear($this->owner);
    }

    public function onAfterDelete() {
        self::clear($this->owner);
    }

    private function getImportantFields() {
        $cachedFields = self::cache_fields_check($this->owner->ClassName, $this->owner->ID);
        if (isset($cachedFields)) {
            return $cachedFields;
        }

        $rawFields = $this->owner->config()->get('progress_fields');
        if (!$rawFields) {
            return;
        }

        // Merge associative / numeric keys
        $fields = [];
        foreach ($rawFields as $key => $value) {
            if (is_int($key)) {
                $key = $value;
            }
            $fields[$key] = $value;
        }

        return self::cache_fields_check($this->owner->ClassName, $this->owner->ID, $fields);
    }

    private function IsNotCompletedField($fieldName, $specOrName) {
        $dbObject = $this->owner->dbObject($fieldName);
        if ($dbObject && !$dbObject->exists()) {
            return true;
        }

        $relObject = $this->owner->relObject($fieldName);
        if ($relObject && !$relObject->exists()) {
            return true;
        }
    }

    //////// Cache //////// 
    /** forgets what was worked out for $object, after it changes */
    public static function clear($object) {
        $key = "{$object->ClassName}-{$object->ID}";
        unset(self::$cache_fields[$key], self::$cache_progress[$key]);
    }

    public static function cache_progress_check($className, $objectID, $result = null) {
        // This is the name used on the permission cache
        // converts something like 'CanEditType' to 'canedittype'.
        $cacheKey = "$className-$objectID";

        if (isset(self::$cache_progress[$cacheKey])) {
            $cachedValues = self::$cache_progress[$cacheKey];
            return $cachedValues;
        }

        self::$cache_progress[$cacheKey] = $result;

        return self::$cache_progress[$cacheKey];
    }

    public static function cache_fields_check($className, $objectID, $result = null) {
        // This is the name used on the permission cache
        // converts something like 'CanEditType' to 'canedittype'.
        $cacheKey = "$className-$objectID";

        if (isset(self::$cache_fields[$cacheKey])) {
            $cachedValues = self::$cache_fields[$cacheKey];
            return $cachedValues;
        }

        self::$cache_fields[$cacheKey] = $result;

        return self::$cache_fields[$cacheKey];
    }

}
