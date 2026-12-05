<?php declare(strict_types=1);

namespace Drago\Permission;

use Attribute;


/** The signal needs the privilege "delete". */
#[Attribute(Attribute::TARGET_METHOD | Attribute::TARGET_CLASS)]
final readonly class Delete implements PrivilegeRule
{
	public const string Name = 'delete';


	public function getPrivilege(): string
	{
		return self::Name;
	}


	public function getParameter(): null
	{
		return null;
	}
}
