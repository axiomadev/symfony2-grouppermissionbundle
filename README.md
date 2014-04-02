Axioma Group Permission Bundle
======================

The Bundle adds support to manage group permissions.

Features
-------------

    - Adds fully functional section to the SonataAdmin

Installation
-------------
    1. Download GroupPermissionBundle via composer
    2. Enable the Bundle
    3. Update database schema
    4. Install assets


    - Add line to the block "require":
        "axioma/group-permission-bundle": "dev-master"

    - Add block "repositories" if not exists or add line to existing:
        "repositories":{
            "axioma/group-permission-bundle":{ "type":"git", "url":"git@lab.axioma.lv:symfony2/grouppermissionbundle.git" }
        },

    - Run composer install

    - Enable bundle in AppKernel.php:
        "new Axioma\GroupPermissionBundle\GroupPermissionBundle(),"

    - Add this admin service

    #    axioma.group.permission.admin.group:
    #        class: Axioma\GroupPermissionBundle\Admin\GroupAdmin
    #        arguments: [null,Axioma\GroupPermissionBundle\Entity\Group,null]
    #        tags:
    #            - {name: sonata.admin, manager_type: orm, group: Служебные, label: Контроль доступа}

    Where Axioma\GroupPermissionBundle\Entity\Group is FOS group class (can be changed by yours)

    - Be sure that you use sonata acl handler. In config.yml:

    sonata_admin:
        security:
            handler: sonata.admin.security.handler.acl
            # acl security information
            information:
                GUEST:    [VIEW, LIST]
                STAFF:    [EDIT, LIST, CREATE]
                EDITOR:   [OPERATOR, EXPORT]
                ADMIN:    [MASTER]
            admin_permissions: [CREATE, LIST, DELETE, UNDELETE, EXPORT, OPERATOR, MASTER]

    - In security.yml (see documentation http://sonata-project.org/bundles/admin/master/doc/reference/security.html#id2):

    security:
        encoders:
            Symfony\Component\Security\Core\User\User: plaintext
            FOS\UserBundle\Model\UserInterface: sha512

        acl:
            connection: default

        access_decision_manager:
            strategy: unanimous

        role_hierarchy:
            ROLE_ADMIN:               [ROLE_USER, ROLE_SONATA_ADMIN]
            ROLE_SUPER_ADMIN:         [ROLE_ADMIN, ROLE_ALLOWED_TO_SWITCH, ROLE_SUPER_ADMIN]
            ROLE_CONTENT_MANAGER:     [ROLE_ADMIN, ROLE_SONATA_ADMIN]
            ROLE_NORMATIVE_EDITOR:    [ROLE_ADMIN, ROLE_SONATA_ADMIN]
            ROLE_ARTICLE_EDITOR:      [ROLE_ADMIN, ROLE_SONATA_ADMIN]
            ROLE_EXPERT:              [ROLE_ADMIN, ROLE_SONATA_ADMIN]
            ROLE_FORUM_ADMIN:         [ROLE_ADMIN, ROLE_SONATA_ADMIN]
            ROLE_ORDER_MANAGER:       [ROLE_ADMIN, ROLE_SONATA_ADMIN]
            SONATA:
    #            - ROLE_SONATA_PAGE_ADMIN_PAGE_EDIT  # if you are using acl then this line must be commented

        providers:
            fos_userbundle:
                id: fos_user.user_provider.username_email

        firewalls:
            # -> custom firewall for the admin area of the URL
            admin:
                switch_user:        true
                context:            user
                pattern:            ^/admin(.*)
                form_login:
                    provider:       fos_userbundle
                    login_path:     /admin/login
                    use_forward:    false
                    check_path:     /admin/login_check
                    failure_path:   null
                    use_referer:    true
                    always_use_default_target_path: true
                    default_target_path: /admin/dashboard
                logout:
                    path:           /admin/logout
                    target:         /admin/login

                anonymous:    true
            # -> end custom configuration

            # default login area for standard users
            main:
                switch_user:        true
                context:            user
                pattern:            ^/
                anonymous:          true

                form_login:
                    success_handler: authentication_handler
                    failure_handler: authentication_handler
                    default_target_path: /
                    provider:       fos_userbundle
    #                provider:       my_userbundle
                    login_path:     homepage
                    check_path:     fos_user_security_check
                    use_forward:    false
                    failure_path:   null

                logout:
                    path: fos_user_security_logout
                    target: homepage

        access_control:
            # URL of FOSUserBundle which need to be available to anonymous users
            - { path: ^/_wdt, role: IS_AUTHENTICATED_ANONYMOUSLY }
            - { path: ^/_profiler, role: IS_AUTHENTICATED_ANONYMOUSLY }
            - { path: ^/login$, role: IS_AUTHENTICATED_ANONYMOUSLY }

            # -> custom access control for the admin area of the URL
            - { path: ^/admin/login$, role: IS_AUTHENTICATED_ANONYMOUSLY }
            - { path: ^/admin/logout$, role: IS_AUTHENTICATED_ANONYMOUSLY }
            - { path: ^/admin/login-check$, role: IS_AUTHENTICATED_ANONYMOUSLY }
            # -> end

            - { path: ^/register, role: IS_AUTHENTICATED_ANONYMOUSLY }
            - { path: ^/resetting, role: IS_AUTHENTICATED_ANONYMOUSLY }

            # Secured part of the site
            # This config requires being logged for the whole site and having the admin role for the admin part.
            # Change these rules to adapt them to your needs
            - { path: ^/admin, role: [ROLE_ADMIN, ROLE_SONATA_ADMIN] }
            - { path: ^/user, role: ROLE_USER }

            - { path: ^/.*, role: IS_AUTHENTICATED_ANONYMOUSLY }
    
    parameters:
        security.acl.permission.map.class: Sonata\AdminBundle\Security\Acl\Permission\AdminPermissionMap

    - Update your database schema:
        php app/console doctrine:schema:update --force

    - Install new assets:
        php app/console assets:publish web --symlink

    - Run php app/console sonata:admin:setup-acl
    - Run php app/console sonata:admin:generate-object-acl