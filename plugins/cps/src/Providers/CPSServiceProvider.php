<?php

namespace Azuriom\Plugin\cps\Providers;

use Azuriom\Extensions\Plugin\BasePluginServiceProvider;
use Azuriom\Models\Permission;

class CPSServiceProvider extends BasePluginServiceProvider
{
    /**
     * Register any plugin services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any plugin services.
     *
     * @return void
     */
    public function boot()
    {
      $this->registerPolicies();

      $this->loadViews();

      $this->loadTranslations();

      $this->loadMigrations();

      $this->registerRouteDescriptions();

      $this->registerUserNavigation();

      $this->registerAdminNavigation();

    }

    /**
     * Returns the routes that should be able to be added to the navbar.
     *
     * @return array
     */
    protected function routeDescriptions()
    {
        return [
            'cps.index' => 'CPS Page'
        ];
    }

}
