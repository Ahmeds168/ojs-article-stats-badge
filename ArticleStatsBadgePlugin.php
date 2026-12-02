<?php

namespace APP\plugins\generic\articleStatsBadge;

use PKP\plugins\GenericPlugin;

class ArticleStatsBadgePlugin extends GenericPlugin
{
    public function register($category, $path, $mainContextId = null)
    {
        $success = parent::register($category, $path, $mainContextId);
        return $success;
    }

    public function getDisplayName()
    {
        return __('plugins.generic.articleStatsBadge.displayName');
    }

    public function getDescription()
    {
        return __('plugins.generic.articleStatsBadge.description');
    }
}
