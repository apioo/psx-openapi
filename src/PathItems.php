<?php

declare(strict_types = 1);

namespace PSX\OpenAPI;

use PSX\Schema\Attribute\Description;

/**
 * @extends \PSX\Record\Record<PathItem>
 */
#[Description('An object to hold reusable Path Item Objects.')]
class PathItems extends \PSX\Record\Record
{
}

