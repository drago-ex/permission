<?php declare(strict_types=1);

namespace Drago\Permission;

use Nette\Application\UI\Component;
use Nette\Application\UI\Form;
use Nette\Application\UI\Presenter;
use Nette\ComponentModel\IComponent;
use Nette\Security\User;
use ReflectionAttribute;
use ReflectionClass;
use ReflectionException;
use ReflectionMethod;
use ReflectionObject;
use function is_string;


/**
 * How the Authorization and AccessCheck traits and the PrivilegeCatalog name and check privileges, kept in one place
 * so that a button is shown exactly when its signal is allowed and the administration offers the same names.
 */
final class PrivilegeResolver
{
	/** The action of the page Nette opens without one; its privilege is "view". */
	private const string DefaultAction = 'default';


	/** The privilege of a page: "view" for the default action, else the name of the action ("users", "detail"). */
	public static function forAction(string $action): string
	{
		return $action === self::DefaultAction ? View::Name : $action;
	}


	/**
	 * The privilege a signal needs, null when the page is enough (View). It comes from the attribute (View, Add, Edit,
	 * Delete, Privilege): of the handle*() method, else of the factory createComponent<Name>() or the class
	 * of the receiving component (a control or a form) or of one of its parents below the presenter. Without
	 * an attribute it is the name of the signal, or the name of the form for its submit ("delete" form → "delete").
	 */
	public static function forSignal(IComponent $component, string $signal): ?string
	{
		$rule = self::findRule($component, $signal);
		$default = $component instanceof Form ? (string) $component->getName() : $signal;
		if ($rule === null) {
			return $default;
		}

		$parameter = $rule->getParameter();
		if ($parameter !== null) {
			$value = $component instanceof Component ? $component->getParameter($parameter) : null;
			return is_string($value) && $value !== '' ? $value : $default;
		}

		return $rule->getPrivilege();
	}


	/**
	 * True when the user has at least one of the privileges on the resource (e.g. a menu item leading to several
	 * actions). A resource or role the ACL does not know throws, as User::isAllowed() of Nette does: it is an error.
	 */
	public static function isAllowed(User $user, string $resource, string $privilege, string ...$privileges): bool
	{
		foreach ([$privilege, ...$privileges] as $item) {
			if ($user->isAllowed($resource, $item)) {
				return true;
			}
		}

		return false;
	}


	/** The privilege attribute of a method (a handler or a factory), null without it. */
	public static function methodRule(ReflectionMethod $method): ?PrivilegeRule
	{
		/** @var ReflectionAttribute<PrivilegeRule>|null $attribute */
		$attribute = $method->getAttributes(PrivilegeRule::class, ReflectionAttribute::IS_INSTANCEOF)[0] ?? null;
		return $attribute?->newInstance();
	}


	/**
	 * The privilege attribute of a class or of one of its parent classes, null without it.
	 * @param ReflectionClass<covariant object> $class
	 */
	public static function classRule(ReflectionClass $class): ?PrivilegeRule
	{
		for ($item = $class; $item !== false; $item = $item->getParentClass()) {
			/** @var ReflectionAttribute<PrivilegeRule>|null $attribute */
			$attribute = $item->getAttributes(PrivilegeRule::class, ReflectionAttribute::IS_INSTANCEOF)[0] ?? null;
			if ($attribute !== null) {
				return $attribute->newInstance();
			}
		}

		return null;
	}


	private static function findRule(IComponent $component, string $signal): ?PrivilegeRule
	{
		if ($component instanceof Component) {
			$rule = self::objectMethodRule($component, $component::formatSignalMethod($signal));
			if ($rule !== null) {
				return $rule;
			}
		}

		for ($item = $component; $item !== null && !$item instanceof Presenter; $item = $item->getParent()) {
			$rule = self::factoryRule($item) ?? self::classRule(new ReflectionObject($item));
			if ($rule !== null) {
				return $rule;
			}
		}

		return null;
	}


	/** The privilege attribute of the factory createComponent<Name>() that created the component in its parent. */
	private static function factoryRule(IComponent $component): ?PrivilegeRule
	{
		$parent = $component->getParent();
		$method = 'createComponent' . ucfirst((string) $component->getName());
		return $parent !== null ? self::objectMethodRule($parent, $method) : null;
	}


	/** The privilege attribute of a method of the object, null without the method or the attribute. */
	private static function objectMethodRule(object $object, string $method): ?PrivilegeRule
	{
		try {
			return self::methodRule(new ReflectionMethod($object, $method));
		} catch (ReflectionException) {
			return null;
		}
	}
}
