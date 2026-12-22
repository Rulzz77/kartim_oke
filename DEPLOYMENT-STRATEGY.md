# Deployment and Branch Workflow

This repository keeps the deployed legacy baseline separate from ongoing development.

## Branch roles

| Branch | Purpose | Framework |
| --- | --- | --- |
| `production` | Preserved baseline from the original GitHub project commit. Use as the legacy rollback/source branch after confirming it matches the live deployment. | Laravel 10.50.5 |
| `development` | Active development branch for new features and maintenance. | Laravel 13.48.0 |
| `main` | Current integrated Laravel 13 code line. Avoid using it as the live source until the hosting branch is deliberately selected. | Laravel 13.48.0 |

## Important hosting rule

EthioDeploy deploys the branch configured as the project's production branch. Creating or pushing a Git branch does not change that setting automatically.

Before changing the production branch in EthioDeploy, inspect the latest successful production deployment and confirm its commit is the legacy baseline commit:

`83752ddf0a6061b743194525b3197296e922a6e9`

If the live deployment uses a different commit, preserve that exact commit as the production branch instead. Do not switch the hosting branch based only on this document.

## Day-to-day development

1. Make new changes on `development`.
2. Run Composer validation, Pint, PHPUnit and Composer audit.
3. Review the preview deployment when the EthioDeploy plan supports branch previews.
4. Promote changes to `production` only after explicit release approval and compatibility checks.

Never push feature work directly to `production`. Never copy production environment secrets into a preview branch.
