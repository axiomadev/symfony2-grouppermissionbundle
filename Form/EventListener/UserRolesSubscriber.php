<?php
namespace Axioma\GroupPermissionBundle\Form\EventListener;

use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Doctrine\ORM\EntityManager;
use Doctrine\Common\Util\Debug;

class UserRolesSubscriber implements EventSubscriberInterface
{
    protected $em;
    protected $roles;
    protected $container;

    public function __construct(EntityManager $em, ContainerInterface $container)
    {
        $this->em = $em;
        $this->container = $container;
        $this->roles = null;
    }

    public static function getSubscribedEvents()
    {
        // Tells the dispatcher that you want to listen on the form.pre_set_data
        // event and that the preSetData method should be called.
        return array(
            FormEvents::SUBMIT => 'Submit',
            FormEvents::PRE_SUBMIT => 'preSubmit',
        );
    }

    public function preSubmit(FormEvent $event)
    {
        $data = $event->getData();

        if (isset ($data['realRoles'])) {
            $this->roles = array_keys($data['realRoles']);
        }
    }

    public function Submit(FormEvent $event)
    {
        if ($this->roles) {
            $roles = array_merge($this->roles, array('ROLE_ADMIN', 'ROLE_USER'));

            $data = $event->getData();

            $data->setRoles($roles);
            $event->setData($data);
        }

    }
}