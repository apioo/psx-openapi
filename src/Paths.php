<?php

declare(strict_types = 1);

namespace PSX\OpenAPI;

use PSX\Schema\Attribute\Description;

/**
 * @extends \PSX\Record\Record<PathItem>
 */
#[Description('Holds the relative paths to the individual endpoints and their operations. The path is appended to the URL from the Server Object in order to construct the full URL. The Paths Object MAY be empty, due to Access Control List (ACL) constraints.')]
class Paths extends \PSX\Record\Record
{
}

