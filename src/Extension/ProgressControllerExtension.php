<?php

use SilverStripe\Control\HTTPResponse;
use SilverStripe\Control\Middleware\HTTPCacheControlMiddleware;
use SilverStripe\Core\Extension;
use SilverStripe\ORM\DataObject;
use SilverStripe\Security\Security;

/** Opt-in endpoint for the DataObject type configured by the controller. */
class ProgressControllerExtension extends Extension
{
    private static $allowed_actions = ['missingProgressFields'];

    private static $url_handlers = ['GET missing' => 'missingProgressFields'];

    public function missingProgressFields(): HTTPResponse
    {
        $controller = $this->getOwner();
        $request = $controller->getRequest();
        HTTPCacheControlMiddleware::singleton()->disableCache(true);
        if (!$request->isGET()) {
            return $controller->httpError(405);
        }
        if (!$member = Security::getCurrentUser()) {
            return $controller->httpError(401);
        }
        $class = $controller->config()->get('progress_record_class');
        if (!is_string($class) || !is_subclass_of($class, DataObject::class)) {
            return $controller->httpError(500);
        }
        $raw = $request->getVar('ids');
        if (!is_string($raw) || strlen($raw) > 125 || substr_count($raw, ',') > 5) {
            return $controller->httpError(400);
        }
        $ids = array_map(
            static fn ($id) => filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]),
            explode(',', $raw)
        );
        if (in_array(false, $ids, true)) {
            return $controller->httpError(400);
        }
        $ids = array_unique($ids);
        $records = [];
        foreach ($class::get()->byIDs($ids) as $record) {
            $records[(int) $record->ID] = $record;
        }
        $questions = [];
        foreach ($ids as $id) {
            $record = $records[$id] ?? null;
            if (!$record || !$record->canView($member) || !$record->canEdit($member)) {
                continue;
            }
            foreach (($record->getProgress() ?: [])['Incomplete'] ?? [] as $field) {
                $questions[] = ['id' => $id, 'field' => $field];
            }
        }
        return HTTPResponse::create(json_encode(['questions' => $questions], JSON_THROW_ON_ERROR))
            ->addHeader('Content-Type', 'application/json');
    }
}
