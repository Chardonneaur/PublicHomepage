<?php
/**
 * Matomo - free/libre analytics platform
 *
 * @link https://matomo.org
 * @license http://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\PublicHomepage;

use Piwik\FrontController;
use Piwik\Piwik;

class PublicHomepage extends \Piwik\Plugin
{
    public function registerEvents()
    {
        return [
            'Request.dispatch' => 'routeAnonymousHomepage',
        ];
    }

    public function routeAnonymousHomepage(&$module, &$action, &$parameters)
    {
        if (!Piwik::isUserIsAnonymous()) {
            return;
        }

        if ($module !== FrontController::DEFAULT_MODULE || !empty($action)) {
            return;
        }

        // Only override the plain homepage request (`/index.php`), not explicit module/action requests.
        if (isset($_GET['module']) || isset($_GET['action'])) {
            return;
        }

        $module = 'PublicHomepage';
        $action = 'index';
        $parameters = [];
    }
}
