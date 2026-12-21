<?php

use SilverStripe\Control\HTTPResponse;
use SilverStripe\Control\Middleware\HTTPCacheControlMiddleware;
use SilverStripe\Core\Extension;
use SilverStripe\Security\Security;

/** Opt-in endpoint for the DataObject type configured by the controller. */
class ProgressControllerExtension extends Extension
{
    private static $progress_max_ids = 6;

    private static $allowed_actions = ['missingProgressFields'];

    private static $url_handlers = ['GET missing' => 'missingProgressFields'];

    public function missingProgressFields(): HTTPResponse
    {
        $controller = $this->getOwner();
        HTTPCacheControlMiddleware::singleton()->disableCache(true);
        if (!$member = Security::getCurrentUser()) {
            return $controller->httpError(401);
        }
        $config = $controller->config();
        $limit = $config->get('progress_max_ids');
        $raw = $controller->getRequest()->getVar('ids');
        if (!is_string($raw)) {
            return $controller->httpError(400);
        }
        $ids = array_map(
            static fn ($id) => filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]),
            array_slice(explode(',', $raw, $limit + 1), 0, $limit)
        );
        if (in_array(false, $ids, true)) {
            return $controller->httpError(400);
        }
        $ids = array_unique($ids);
        $class = $config->get('progress_record_class');
        $records = [];
        foreach ($class::get()->byIDs($ids) as $record) {
            $records[(int) $record->ID] = $record;
        }
        $missing = [];
        foreach ($ids as $id) {
            $record = $records[$id] ?? null;
            if (!$record || !$record->canView($member) || !$record->canEdit($member)) {
                continue;
            }
            foreach ($record->getProgress()['Incomplete'] ?? [] as $field) {
                $missing[] = ['id' => $id, 'field' => $field];
            }
        }
        return HTTPResponse::create(json_encode(['missing' => $missing], JSON_THROW_ON_ERROR))
            ->addHeader('Content-Type', 'application/json');
    }
}
