Axioma Group Permission Bundle
======================

The Bundle adds support to manage group permissions.

Features
-------------

- Adds fully functional section to the SonataAdmin

Preview
-------------
![Group Permission Bundle](http://cl.ly/image/3a3r3B2M0N1J/Screenshot%202014-05-20%2009.59.14.png)

Installation
-------------

1. Add bundle into composer.json
2. And add axioma repository for all our bundles
3. Download GroupPermissionBundle via composer
4. Enable the Bundle
5. Update database schema
6. Install assets
7. Configure sonata_admin section in config.yml
8. Configure your security.yml
9. Add parameter to parameters.yml
10. Run commands to setup ACL
11. (Optionally) Change group for sonata dashboard
12. (Optionally) Change label for sonata dashboard

***

#### 1. Add line to the block "require":

```yaml
"axioma/group-permission-bundle": "dev-master"
```

#### 2. Add "repositories" block if not exists or add line to existing:

```yaml
{
    "repositories": [
        {
            "type": "composer",
            "url": "http://packages.axioma.lv"
        }
    ]
}
```

#### 3. Run composer

```bash
composer update axioma/group-permission-bundle
```

#### 4. Enable bundle in AppKernel.php

```php
new Axioma\GroupPermissionBundle\GroupPermissionBundle(),
```
#### 5. Update database schema

```bash
php app/console doctrine:schema:update --force
```

#### 6. Install new assets

```bash
php app/console assets:publish web --symlink
```

#### 7. Configure sonata_admin section in config.yml

```yaml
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
```

#### 8. Configure your security.yml

```yaml
security:
    encoders:
        FOS\UserBundle\Model\UserInterface: sha512

    acl:
        connection: default

    access_decision_manager:
        strategy: unanimous

    role_hierarchy:
        ROLE_ADMIN:       [ROLE_USER, ROLE_SONATA_ADMIN]
        ROLE_SUPER_ADMIN: [ROLE_ADMIN, ROLE_ALLOWED_TO_SWITCH]

    providers:
        fos_userbundle:
             id: fos_user.user_manager

    firewalls:
        dev:
            pattern:  ^/(_(profiler|wdt)|css|images|js)/
            security: false

        admin:
            pattern:            /admin(.*)
            context:            user
            form_login:
                provider:       fos_userbundle
                login_path:     sonata_user_admin_security_login
                use_forward:    false
                check_path:     sonata_user_admin_security_check
                failure_path:   null
                use_referer:    true
                always_use_default_target_path: true
                default_target_path: sonata_admin_dashboard
            logout:
                path:           sonata_user_admin_security_logout
                target:         sonata_user_admin_security_login
            anonymous:          true

        main:
            pattern: .*
            context: main
            anonymous: true
            form_login:
                provider: fos_userbundle
                csrf_provider: form.csrf_provider
                login_path: "/%locale%/login"
            logout: true
            anonymous: true

    access_control:
        # URL of FOSUserBundle which need to be available to anonymous users
        - { path: "^/[a-z]{2}/login$", role: IS_AUTHENTICATED_ANONYMOUSLY }
        - { path: "^/[a-z]{2}/register", role: IS_AUTHENTICATED_ANONYMOUSLY }
        - { path: "^/[a-z]{2}/resetting", role: IS_AUTHENTICATED_ANONYMOUSLY }

        # Admin login page needs to be access without credential
        - { path: "^/[a-z]{2}/admin/login$", role: IS_AUTHENTICATED_ANONYMOUSLY }
        - { path: "^/[a-z]{2}/admin/logout$", role: IS_AUTHENTICATED_ANONYMOUSLY }
        - { path: "^/[a-z]{2}/admin/login_check$", role: IS_AUTHENTICATED_ANONYMOUSLY }

        # Admin
        - { path: "^/[a-z]{2}/admin", role: [ROLE_ADMIN, ROLE_SONATA_ADMIN] }

        # Frontend
        - { path: ^/.*, role: IS_AUTHENTICATED_ANONYMOUSLY }

    parameters:
        security.acl.permission.map.class: Sonata\AdminBundle\Security\Acl\Permission\AdminPermissionMap
```

#### 9. Add parameter to parameters.yml

```yaml
security.acl.permission.map.class: Sonata\AdminBundle\Security\Acl\Permission\AdminPermissionMap
```

#### 10. Run commands to setup ACL

```bash
php app/console sonata:admin:setup-acl
php app/console sonata:admin:generate-object-acl
```

#### 11. (Optionally) Add parameter to your services.yml

```yaml
axioma.group.permission.admin.group: 'Users'
```

#### 12. (Optionally) Add parameter to your services.yml

```yaml
axioma.group.permission.admin.label: 'Groups & Permissions'
```

