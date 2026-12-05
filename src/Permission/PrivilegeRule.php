<?php declare(strict_types=1);

namespace Drago\Permission;


/**
 * An attribute that sets the privilege of a signal: View, Add, Edit, Delete or Privilege. The Authorization trait
 * checks it on the presenter as the resource, the PrivilegeCatalog lists it.
 */
interface PrivilegeRule
{
	/** The privilege, null when the page is enough (View) or when it comes from a parameter. */
	function getPrivilege(): ?string;

	/** The signal parameter whose value is the privilege, null without it. */
	function getParameter(): ?string;
}
