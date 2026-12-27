<?php

declare(strict_types=1);

namespace Modules\AI\Exceptions;

use RuntimeException;

/**
 * URL rifiutato dalla policy anti-SSRF (schema, host, porta, indirizzo non pubblico, redirect, tipo contenuto).
 */
final class UnsafeUrlException extends RuntimeException {}
