DOCKER_COMPOSE = docker-compose -f docker-compose.yml
PHP_SERVICE = php-fpm

build:
	$(DOCKER_COMPOSE) build
up:
	$(DOCKER_COMPOSE) up -d
down:
	$(DOCKER_COMPOSE) down
php-fpm:
	$(DOCKER_COMPOSE) exec php-fpm bash
run-all:
	$(DOCKER_COMPOSE) exec php-fpm php yii migrate --interactive=0
	$(DOCKER_COMPOSE) exec php-fpm php yii migrate-mongodb/up
	$(DOCKER_COMPOSE) exec php-fpm php yii seeder/users
	$(DOCKER_COMPOSE) exec php-fpm php yii seeder/user-activities
	$(DOCKER_COMPOSE) exec php-fpm php yii seeder/user-activity-logs


