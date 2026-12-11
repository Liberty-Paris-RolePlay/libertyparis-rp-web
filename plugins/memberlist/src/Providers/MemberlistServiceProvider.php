<?php

namespace Azuriom\Plugin\Memberlist\Providers;

use Azuriom\Extensions\Plugin\BasePluginServiceProvider;
use Azuriom\Models\Permission;
use Azuriom\Plugin\Memberlist\Models\Memberlist;
use Illuminate\Database\Eloquent\Relations\Relation;


class MemberlistServiceProvider extends BasePluginServiceProvider
{
    

    /**
     * Register any plugin services.
     *
     * @return void
     */
    public function register()
    {
         //$this->registerMiddleware();

        //
    }

    /**
     * Bootstrap any plugin services.
     *
     * @return void
     */
    public function boot()
    {
        // $this->registerPolicies();

        $this->loadViews();

        $this->loadTranslations();

        $this->loadMigrations();

        $this->registerRouteDescriptions();

        #$this->registerAdminNavigation();

        $this->registerUserNavigation();

        Permission::registerPermissions([
            'memberlist.admin' => 'memberlist::messages.permission',
        ]);

        #Relation::morphMap(['rust.memberlist' => Memberlist::class]);

        //
    }

    /**
     * Returns the routes that should be able to be added to the navbar.
     *
     * @return array
     */
    protected function routeDescriptions()
    {
         return [
            'memberlist.index' => trans('memberlist::messages.title'),
        ];
    }

    /**
     * Return the admin navigations routes to register in the dashboard.
     *
     * @return array
     */
    protected function adminNavigation()
    {
        return [
            //
        ];
    }

    /**
     * Return the user navigations routes to register in the user menu.
     *
     * @return array
     */
    protected function userNavigation()
    {
        return [
            //
        ];
    }
}
