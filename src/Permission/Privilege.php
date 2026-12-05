<?php declare(strict_types=1);

namespace Drago\Permission;

use Attribute;
use Nette\InvalidArgumentException;


/**
 * A privilege of its own for an operation that is no view, add, edit or delete: #[Privilege('publish')], or the value
 * of a signal parameter: #[Privilege(parameter: 'name')] (row actions of a grid, falls back to the signal name).
 */
#[Attribute(Attribute::TARGET_METHOD | Attribute::TARGET_CLASS)]
final readonly class Privilege implements PrivilegeRule
{
	public function __construct(
		private ?string $privilege = null,
		private ?string $parameter = null,
	) {
		if ($privilege === null && $parameter === null) {
			throw new InvalidArgumentException('The attribute Privilege needs a privilege or a parameter.');
		}
	}


	public function getPrivilege(): ?string
	{
		return $this->privilege;
	}


	public function getParameter(): ?string
	{
		return $this->parameter;
	}
}
