DOCKER_COMPOSE = docker-compose -f docker-compose.yml
PHP_SERVICE = php-fpm

build:
	$(DOCKER_COMPOSE) build
up:
	$(DOCKER_COMPOSE) up -d
down:
	$(DOCKER_COMPOSE) down
php-fpm:
	docker-compose exec php-fpm bash
clear:
	docker-compose run --rm php-fpm php artisan opti:clear
unit: build
	$(DOCKER_COMPOSE) run --rm $(PHP_SERVICE) php artisan test --testsuite=Unit


