.PHONY: setup test format format-check analyse validate
setup:
	composer install
	composer setup
test:
	composer test
format:
	composer format
format-check:
	composer format-check
analyse:
	composer analyse
validate:
	composer run validate
