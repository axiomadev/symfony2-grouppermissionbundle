<?php
namespace Axioma\GroupPermissionBundle\Form\Type;

use Doctrine\ORM\EntityManager;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormView;
use Symfony\Component\Form\FormBuilder;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolverInterface;

use Symfony\Component\DependencyInjection\Container;
use Doctrine\Common\Util\Debug;


class AdminAclType extends AbstractType
{
    /**
     * @var EntityManager
     */
    private $em;

    private $container;

    /**
     * @param EntityManager $em
     * @param Container $container
     */
    public function __construct(EntityManager $em, Container $container)
    {
        $this->em = $em;
        $this->container = $container;
    }

    public function buildForm(FormBuilderInterface $builder, array $options)
    {

        foreach ($options['data'] as $key => $value) {
            $i = 1;

            if (isset($value['roles'])) {
                foreach ($value['roles'] as $role) {
                    $builder->add($role, 'checkbox', array('attr' => array('class' => $key . ' ' . 'group_' . $i++), 'required' => false, 'data' => in_array($role, $options['roles']), 'mapped' => false));
                }
            }
        }

    }

    /**
     * {@inheritdoc}
     */
    public function setDefaultOptions(OptionsResolverInterface $resolver)
    {
        $resolver->setDefaults(
            array(
                'roles' => array()
            )
        );
    }

    /**
     * Pass the image url to the view
     *
     * @param FormView $view
     * @param FormInterface $form
     * @param array $options
     */
    public function buildView(FormView $view, FormInterface $form, array $options)
    {
        $view->vars['permissions'] = array('0' => 'Guest [VIEW, LIST]', '1' => 'Staff [..+EDIT,CREATE]', '2' => 'Editor [..+DELETE, EXPORT]', '3' => 'Admin [MASTER]');
        $view->vars['roles'] = $form->getData();
    }

    /**
     * {@inheritDoc}
     */
    public function getName()
    {
        return 'admin_acl';
    }
}