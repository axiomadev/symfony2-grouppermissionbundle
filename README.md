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

    - Update your database schema:
        php app/console doctrine:schema:update --force

    - Install new assets:
        php app/console assets:publish web --symlink