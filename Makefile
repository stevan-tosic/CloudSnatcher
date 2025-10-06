.PHONY: test help
.DEFAULT_GOAL := test

PHPUNIT = ./vendor/bin/phpunit -c ./phpunit.xml
PHPUNIT_NO_COVERAGE = ./vendor/bin/phpunit -c ./phpunit.xml --no-coverage

test:
	${PHPUNIT_NO_COVERAGE}