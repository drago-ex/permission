<?php declare(strict_types=1);

namespace Drago\Permission;

use Attribute;


/** The privilege of the page (its action) is enough: sorting, paging, a preview, opening a dialog. */
#[Attribute(Attribute::TARGET_METHOD | Attribute::TARGET_CLASS)]
final readonly class View implements PrivilegeRule
{
	public function getPrivilege(): null
	{
		return null;
	}


	public function getParameter(): null
	{
		return null;
	}
}
