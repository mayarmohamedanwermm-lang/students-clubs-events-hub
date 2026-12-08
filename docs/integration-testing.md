# Integration testing and combined coverage

The original PHPUnit tests are unchanged. GitHub Actions provisions a disposable MySQL 8 service, imports the project schema under `campusconnect_test`, and creates synthetic accounts and events. It then runs the PHPUnit tests, four HTTP integration test methods (each makes multiple requests), and the five existing Gherkin scenarios through Behave. The HTTP tests exercise the PHP built-in server, sessions, real PDO/MySQL, page rendering, form validation, search, permissions, registration, capacity, cancellation, promotion, membership, and admin event creation. Gherkin assertions also inspect persisted registration statuses.

HTTP coverage is collected per request with Xdebug, merged with PHPUnit coverage using php-code-coverage, and reported in HTML with the original source scope (`includes`, `public`, `config`; only the example DB config is excluded). CI fails when combined line coverage is below 80%. The coverage artifact is uploaded even if the threshold fails, provided coverage was generated. If a test fails, inspect the integration step and the server-log artifact. A green CI result and actual measured coverage are required; neither is guaranteed by installing the patch.

## Run

Apply the update to the project root, then commit and push the changed files. Open GitHub Actions > CampusConnect CI > latest workflow. No local MySQL database or `config/database.php` needs to be changed. The test configuration is copied only on the disposable CI runner. Do not copy it to your local config. The test credentials are synthetic and not production credentials.

## Security fix

`verify_csrf()` previously accepted a missing token if the session did not yet have a token. The updated helper rejects missing/empty tokens; HTTP tests check this case. All existing PHPUnit tests remain in place.

## Verification status

PHP syntax, Python compilation and workflow YAML parsing were checked when preparing this patch. The full integration suite and measured coverage must be verified on GitHub Actions because the preparation runtime lacks MySQL, Xdebug and installed Composer dependencies.
