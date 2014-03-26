<?php

namespace Axioma\GroupPermissionBundle\Admin;

use Sonata\AdminBundle\Admin\AdminInterface;
use Knp\Menu\ItemInterface as MenuItemInterface;
use Sonata\AdminBundle\Admin\AdminExtension;
use Sonata\AdminBundle\Admin\Admin;
use Sonata\AdminBundle\Route\RouteCollection;

class RemoveAclAdminExtension extends AdminExtension
{

    /**
     * @param AdminInterface $admin
     * @param RouteCollection $collection
     */
    public function configureRoutes(AdminInterface $admin,RouteCollection $collection)
    {
        $collection->remove('acl');
    }
}
