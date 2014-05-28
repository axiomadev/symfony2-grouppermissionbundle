<?php

namespace Axioma\GroupPermissionBundle\Admin;

use Sonata\AdminBundle\Admin\Admin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Show\ShowMapper;
use Sonata\UserBundle\Admin\Model\GroupAdmin as SonataGroupAdmin;
use Axioma\GroupPermissionBundle\Form\EventListener\UserRolesSubscriber;


class GroupAdmin extends SonataGroupAdmin
{
    protected $baseRouteName = 'group_permission';
    protected $baseRoutePattern = 'group_permission';
    protected $classnameLabel = 'group_permission';

    public function getIcon()
    {
        return 'bundles/grouppermission/icons/group.png';
    }

    /**
     * {@inheritdoc}
     */
    public function getExportFormats()
    {
        return array(
            'xml', 'csv', 'xls'
        );
    }

    public function getFormTheme()
    {
        return array_merge(
            parent::getFormTheme(),
            array('GroupPermissionBundle:Form:fields.html.twig')
        );
    }

    /**
     * Get Admin Batch Actions
     *
     * @return array|null
     */
    public function getBatchActions()
    {
        //Add Batch Actions (Activate/Deactivate Element)
        if (
            $this->hasRoute('edit') && $this->isGranted('EDIT') &&
            $this->hasRoute('delete') && $this->isGranted('DELETE')
        ) {
            //Get Batch Actions + merge parent batch actions
            $actions = $this->getConfigurationPool()->getContainer()->get('axioma.admin')->getBatchActions($activateDeactivateBatchAction = false);
            $actions = array_merge($actions, parent::getBatchActions());
        } else {
            $actions = null;
        }

        return $actions;
    }

    /**
     * {@inheritdoc}
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add(
                'name',
                null,
                array(
                    'label' => 'admin.group.name'
                )
            )
            ->add('_action',
                'actions',
                array(
                    'actions' => array(
                        'edit' => array(),
                        'delete' => array()
                    ),
                )
            );
    }

    /**
     * {@inheritdoc}
     */
    protected function configureFormFields(FormMapper $formMapper)
    {
        $roles = array();
        if ($this->getSubject()->getId()) {
            $roles = $this->getSubject()->getRoles();
        }

        $formMapper
            ->add(
                'name',
                null,
                array(
                    'label' => 'admin.group.name'
                )
            )
            ->with('admin.group.access_control_table')
            ->add(
                'realRoles',
                'admin_acl',
                array(
                    'required' => false,
                    'roles' => $roles,
                    'label' => false,
                    'data' => $this->getAdminClassRoles(),
                    'mapped' => false
                )
            );

        $formMapper->getFormBuilder()->addEventSubscriber(new UserRolesSubscriber($this->getConfigurationPool()->getContainer()->get('doctrine')->getManager(), $this->getConfigurationPool()->getContainer()));
    }

    protected function getAdminClassRoles()
    {
        $roles = null;

        foreach ($this->getConfigurationPool()->getAdminServiceIds() as $id) {
            try {
                $admin = $this->getConfigurationPool()->getInstance($id);
            } catch (\Exception $e) {
                continue;
            }

            $securityHandler = $admin->getSecurityHandler();

            $baseRole = $securityHandler->getBaseRole($admin);

            foreach ($admin->getSecurityInformation() as $role => $permissions) {
                $role = sprintf($baseRole, $role);
                $roles[sprintf($baseRole, '')]['roles'][] = $role;
            }
            // Save Role group label
            $roles[sprintf($baseRole, '')]['label'] = $admin->getLabel();

        }

        return $roles;
    }

}