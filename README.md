# EBANX take-home – Ipkiss API

Implementation of the [Ipkiss](https://ipkiss.ebanx.ninja/) API in plain PHP 8.2+ (no framework).

| Endpoint | Description |
| --- | --- |
| `POST /reset` | Clears all state → `200 OK` |
| `GET /balance?account_id={id}` | `200 {balance}` or `404 0` |
| `POST /event` | `deposit`, `withdraw` or `transfer` → `201 {json}` or `404 0` |

## Running

```bash
composer install
composer serve          # php -S 0.0.0.0:8000 -t public
ngrok http 8000         # expose it and paste the https URL into ipkiss.ebanx.ninja
```

## Tests

```bash
composer test
```

`tests/Http/IpkissScriptTest.php` replays the official test script, in order, through the HTTP kernel.

## Structure

```
public/index.php            entry point: wires the repository, service and kernel
src/
  Domain/                   Account, AccountRepository (contract), AccountNotFound
  Application/              AccountService – the use cases (reset, balance, deposit, withdraw, transfer)
  Infrastructure/           InMemoryAccountRepository (tests), JsonFileAccountRepository (runtime)
  Http/                     Request, Response, Router, Kernel (routes) and one controller per endpoint
tests/
  Unit/                     service and repository tests
  Http/                     end-to-end tests through the kernel
```

Dependencies point inward: `Http` → `Application` → `Domain` ← `Infrastructure`.
The business rules don't depend on HTTP, and controllers only translate requests to service calls and results back to responses.

## Design notes

- **Why a file?** Durability is not a requirement, but PHP is share-nothing: each request runs in a new process,
  so an in-memory array would be gone on the next request. A scratch JSON file (`var/accounts.json`, or the
  path in `IPKISS_STORAGE`) is the simplest shared state with no extra service. It's one implementation of
  `AccountRepository`, so it can be replaced without touching the domain.
- **Only what the spec asks for.** For example, there is no overdraft rule, because the spec does not define one.
  If one is needed, it belongs in `Account::withdraw()`.
- **Small input validation.** An unknown event type or an invalid payload returns `400` instead of a PHP error.
