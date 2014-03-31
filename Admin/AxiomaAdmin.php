<?php
namespace Axioma\GroupPermissionBundle\Admin;

use Symfony\Component\DependencyInjection\ContainerInterface;
use Doctrine\ORM\EntityManager;
use Doctrine\Common\Util\Debug;

class AxiomaAdmin
{
    /**
     * @var EntityManager
     */
    protected $em;

    public function __construct(EntityManager $em)
    {
        $this->em = $em;
    }

    /**
     * @param $repositoryName
     * @return int
     */
    public function getLastPosition($repositoryName)
    {
        $result = $this->em->getRepository($repositoryName)
            ->getLastPosition();

        if (array_key_exists(0, $result)) {

            return $result[0][1];
        }

        return 0;
    }

    /**
     * @param $repositoryName
     * @param null $type
     * @return int
     */
    public function getServiceFirstPosition($repositoryName, $type = null)
    {
        $result = $this->em->getRepository($repositoryName)
            ->getServiceFirstPosition($type);

        if (array_key_exists(0, $result)) {

            return $result[0][1];
        }

        return 0;
    }

    /**
     * @param $repositoryName
     * @param null $type
     * @return int
     */
    public function getServiceLastPosition($repositoryName, $type = null)
    {
        $result = $this->em->getRepository($repositoryName)
            ->getServiceLastPosition($type);

        if (array_key_exists(0, $result)) {
            return $result[0][1];
        }

        return 0;
    }

    public function getBatchActions($activate = false)
    {
        $actions['doNothing'] = array(
            'label' => '',
            'ask_confirmation' => false
        );
        if ($activate) {
            $actions['activate'] = array(
                'label' => 'Активировать',
                'ask_confirmation' => true
            );
            $actions['Deactivate'] = array(
                'label' => 'Деактивировать',
                'ask_confirmation' => true
            );

        }
        return $actions;
    }

}