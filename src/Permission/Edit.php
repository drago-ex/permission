<?php declare(strict_types=1);

namespace Drago\Permission;

use Attribute;


/** The signal needs the privilege "edit". */
#[Attribute(Attribute::TARGET_METHOD | Attribute::TARGET_CLASS)]
final readonly class Edit implements PrivilegeRule
{
	public const string Name = 'edit';


	public function getPrivilege(): string
	{
		return self::Name;
	}


	public function getParameter(): null
	{
		return null;
	}
}
