# DKIM Validate CLI Application

A demo application showcasing how to validate DKIM signatures in raw RFC822 emails using the [andrew72ru/dkim-lib](https://github.com/andrew72ru/dkim-lib) library.

## Purpose

This project demonstrates a practical, minimal integration of dkim-lib inside a Symfony Console command. It reads a raw .eml file, validates its DKIM signature(s), prints a human‑readable result, and exits with an appropriate status code.

## Requirements

- Docker and Docker Compose

## Installation

Clone the repository, build the containers, and install dependencies:

```
docker compose build
docker compose up -d
docker compose exec app composer install
```

- Replace var/mailExamples/dkim-check.eml with the path to any RFC822 .eml file you want to check.
- On success, you’ll see a success message and the command will exit with code 0.
- On failure, you’ll see an error message and a non‑zero exit code.

## Usage

Run the command inside the container:

```
docker compose exec app bin/console app:dkim:check-signature var/mailExamples/dkim-check.eml
```

Notes:
- The container mounts the project directory into /var/www/app.

## Exit codes and output
The command prints a readable description based on dkim-lib’s StatusCode and exits with:
- 0: DKIM validation succeeded
- Non‑zero: DKIM validation failed (the console output explains why)
