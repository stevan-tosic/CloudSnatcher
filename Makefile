.PHONY: test code-style fix-code-style help
.DEFAULT_GOAL := test

PHPUNIT = ./vendor/bin/phpunit -c ./phpunit.xml
PHPUNIT_NO_COVERAGE = ./vendor/bin/phpunit -c ./phpunit.xml --no-coverage
PHPCSFIXER_FIX = ./vendor/bin/php-cs-fixer fix --config=.php-cs-fixer.php -v --diff --using-cache=no
PHPCSFIXER_CHECK = ${PHPCSFIXER_FIX} --dry-run

test:
	${PHPUNIT_NO_COVERAGE}

code-style:
	${PHPCSFIXER_CHECK}

fix-code-style:
	${PHPCSFIXER_FIX}

help:
	# Usage:
	#   make <target> [OPTION=value]
	#
	# Targets:
	#   code-style     Check codestyle using phpcs
	#   fix-code-style Check codestyle using phpcs
	#   test (default) Run all the tests with phpunit
