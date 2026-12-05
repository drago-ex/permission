<?php declare(strict_types=1);

namespace Drago\Permission;

use Attribute;


/** The signal needs the privilege "add". */
#[Attribute(Attribute::TARGET_METHOD | Attribute::TARGET_CLASS)]
final readonly class Add implements PrivilegeRule
{
	public const string Name = 'add';


	public function getPrivilege(): string
	{
		return self::Name;
	}


	public function getParameter(): null
	{
		return null;
	}
}
