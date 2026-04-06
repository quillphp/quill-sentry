# Quill Sentry Middleware

Sentry integration for the [Quill PHP Framework](https://quillphp.com). Provides effortless error tracking and performance monitoring.

## Installation

```bash
composer require quillphp/sentry
```

## Usage

```php
use Quill\Sentry\Sentry;

$app->use(Sentry::new([
    'dsn' => 'your-sentry-dsn',
    'environment' => 'production',
]));
```

## Configuration

| Option | Default | Description |
|---|---|---|
| \`environment\` | \`'production'\` | The environment name. |
| \`release\` | \`'1.0.0'\` | Application release version. |
| \`sample_rate\` | \`1.0\` | Percentage of errors to report (0 to 1). |
| \`traces_sample_rate\` | \`null\` | Percentage of transactions to report for tracing (0 to 1). |

## License

MIT
