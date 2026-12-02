<?php

namespace APP\plugins\generic\articleStatsBadge;
use APP\core\Application;
use Illuminate\Support\Facades\DB;
use PKP\plugins\GenericPlugin;
use PKP\plugins\Hook;

class ArticleStatsBadgePlugin extends GenericPlugin
{
    public function register($category, $path, $mainContextId = null)
    {
        $success = parent::register($category, $path, $mainContextId);
        if ($success && $this->getEnabled($mainContextId)) {
            Hook::add('Templates::Article::Details', $this->showBadge(...));
        }
        return $success;
    }

    public function showBadge(string $hookName, array $args): bool
    {
        $output = &$args[2];
        $output .= '<div class="article-stats-badge">Stats coming soon</div>';
        return false;
    }

    public function getCounts(int $submissionId): array
{
    $views = DB::table('metrics_submission')
        ->where('submission_id', $submissionId)
        ->where('assoc_type', Application::ASSOC_TYPE_SUBMISSION)
        ->sum('metric');

    $downloads = DB::table('metrics_submission')
        ->where('submission_id', $submissionId)
        ->where('assoc_type', Application::ASSOC_TYPE_SUBMISSION_FILE)
        ->sum('metric');

    return ['views' => (int) $views, 'downloads' => (int) $downloads];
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
