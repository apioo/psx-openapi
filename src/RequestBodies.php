<?php

declare(strict_types = 1);

namespace PSX\OpenAPI;

use PSX\Schema\Attribute\Description;

/**
 * @extends \PSX\Record\Record<RequestBody>
 */
#[Description('An object to hold reusable Request Body Objects.')]
class RequestBodies extends \PSX\Record\Record
{
}

