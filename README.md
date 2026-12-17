SLUStart_122026
===============

# Install

```shell
$ git clone https://github.com/Guikingone/SLUStart_122026.git
$ cd "./SLUStart_122026"
$ echo "DATABASE_URL=\"sqlite:///%kernel.project_dir%/var/data_%kernel.environment%.db\"" > .env.local
$ symfony composer install
$ symfony console doctrine:migration:migrate --no-interaction --allow-no-migration
$ symfony console foundry:load-fixtures catalog --no-interaction
$ symfony serve
```

# Users

| username | password | roles        |
|----------|----------|--------------|
| reader     | reader     | -            |
| admin    | admin    | `ROLE_ADMIN` |
