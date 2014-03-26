<?php

namespace Axioma\GroupPermissionBundle\Admin;

use Axioma\GroupPermissionBundle\Form\EventListener\UserRolesSubscriber;
use Sonata\AdminBundle\Admin\Admin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Show\ShowMapper;
use Sonata\UserBundle\Admin\Model\UserAdmin as SonataUserAdmin;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Doctrine\Common\Util\Debug;
use Sonata\AdminBundle\Route\RouteCollection;
use Symfony\Component\Security\Core\SecurityContextInterface;
use Axioma\GroupPermissionBundle\Entity\User;

class UserAdmin extends SonataUserAdmin
{
    protected $userManager;

    public function __construct($code, $class, $baseControllerName, $container = null, SecurityContextInterface $securityContext = null)
    {
        parent::__construct($code, $class, $baseControllerName);
        $this->container = $container;
        $this->securiyContext = $securityContext;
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

    public function getIcon()
    {
        return 'bundles/platform/icons/users.png';
    }

    public function getUserManager()
    {
        if (!$this->userManager) {
            $this->userManager = $this->configurationPool->getContainer()->get('fos_user.user_manager');
        }
        return $this->userManager;
    }


    /**
     * @param DatagridMapper $datagridMapper
     */
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        //Remove Parent Filters
    }

    /**
     * @param ListMapper $listMapper
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('username', null, array('sortable' => false))
            ->add('email', null, array('sortable' => false));
        if ($this->isGranted('MASTER')) {
            $listMapper
                ->add('enabled', null, array('sortable' => false, 'editable' => true));
        }
        $listMapper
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
        $formMapper
            ->with('General')
            ->add('username')
            ->add('email')
            ->add('plainPassword', 'repeated', array(
                'type' => 'password',
                'invalid_message' => 'The password fields must match.',
                'required' => false,
                'first_options' => array('label' => 'Password'),
                'second_options' => array('label' => 'Repeat Password'),
            ));
        $formMapper
            ->add('enabled', null, array('required' => false));
        $formMapper->add('groups');
    }

}