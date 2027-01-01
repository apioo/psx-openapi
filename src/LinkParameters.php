<?php

declare(strict_types = 1);

namespace PSX\OpenAPI;

use PSX\Schema\Attribute\Description;

/**
 * @extends \PSX\Record\Record<mixed>
 */
#[Description('A map representing parameters to pass to an operation. The key is the parameter name, the value a constant or a runtime expression.')]
class LinkParameters extends \PSX\Record\Record
{
}

