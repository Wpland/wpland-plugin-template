<?php

declare(strict_types=1);

namespace WPLand\Core\Http\API\WordPress;

use WPLand\Core\Http\API\Contracts\ErrorReporter;
use WPLand\Core\Support\Diagnostics\DiagnosticReporter;
use WPLand\Core\Support\Diagnostics\FailureContext;
use WPLand\Core\Support\Diagnostics\PhpDiagnosticReporter;

final class PhpErrorReporter implements ErrorReporter
{
    private DiagnosticReporter $reporter;

    public function __construct(?DiagnosticReporter $reporter = null, private string $scope = 'wpland-core')
    {
        $this->reporter = $reporter ?? new PhpDiagnosticReporter();
    }

    public function report(\Throwable $error): void
    {
        $context = new FailureContext('http.api', $this->scope, 'api_unhandled');
        try {
            $this->reporter->report($error, $context);
        } catch (\Throwable) {
            (new PhpDiagnosticReporter())->report($error, $context);
        }
    }
}
