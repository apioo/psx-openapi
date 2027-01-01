<?php

declare(strict_types = 1);

namespace PSX\OpenAPI;

use PSX\Schema\Attribute\Description;

/**
 * @extends \PSX\Record\Record<SecurityScheme>
 */
#[Description('An object to hold reusable Security Scheme Objects.')]
class SecuritySchemes extends \PSX\Record\Record
{
}

