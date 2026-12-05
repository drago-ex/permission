<?php declare(strict_types=1);

/**
 * Test: Drago\Permission\PrivilegeResolver
 */

use Drago\Permission\Privilege;
use Drago\Permission\PrivilegeResolver;
use Fixture\Blog\BlogPresenter;
use Nette\Security\IIdentity;
use Nette\Security\Permission;
use Nette\Security\SimpleIdentity;
use Nette\Security\User;
use Nette\Security\UserStorage;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';
require __DIR__ . '/../fixtures/Blog/BlogPresenter.php';


final class IdentityStorage implements UserStorage
{
	public function __construct(
		private IIdentity $identity,
	) {
	}


	public function saveAuthentication(IIdentity $identity): void
	{
	}


	public function clearAuthentication(bool $clearIdentity): void
	{
	}


	public function getState(): array
	{
		return [true, $this->identity, null];
	}


	public function setExpiration(?string $expire, bool $clearIdentity): void
	{
	}
}


$acl = new Permission;
$acl->addRole('editor');
$acl->addResource('Backend:Permission');
$acl->allow('editor', 'Backend:Permission', 'users');
$user = new User(storage: new IdentityStorage(new SimpleIdentity(1, ['editor'])), authorizator: $acl);


test('Any of the privileges allows the resource', function () use ($user) {
	Assert::true(PrivilegeResolver::isAllowed($user, 'Backend:Permission', 'users'));
	Assert::true(PrivilegeResolver::isAllowed($user, 'Backend:Permission', 'default', 'users'));
	Assert::false(PrivilegeResolver::isAllowed($user, 'Backend:Permission', 'default', 'delete'));
});


test('A resource the ACL does not know is an error, as in Nette', function () use ($user) {
	Assert::exception(fn() => PrivilegeResolver::isAllowed($user, 'Backend:Missing', 'default'), Nette\InvalidStateException::class);
});


test('The page default needs the privilege view, other pages their own name', function () {
	Assert::same('view', PrivilegeResolver::forAction('default'));
	Assert::same('users', PrivilegeResolver::forAction('users'));
	Assert::same('edit', PrivilegeResolver::forAction('edit'));
});


test('The attributes set the privilege of a signal', function () {
	$articles = (new BlogPresenter)['articles'];
	Assert::same('add', PrivilegeResolver::forSignal($articles, 'add'));
	Assert::same('edit', PrivilegeResolver::forSignal($articles, 'save'));
	Assert::same('delete', PrivilegeResolver::forSignal($articles, 'remove'));
	Assert::same('publish', PrivilegeResolver::forSignal($articles, 'publish'));
	Assert::null(PrivilegeResolver::forSignal($articles, 'preview'));
	Assert::same('delete', PrivilegeResolver::forSignal($articles, 'delete'));
});


test('Privilege with a parameter takes the value of the signal parameter', function () {
	$presenter = new BlogPresenter;
	$articles = $presenter['articles'];
	$articles->loadState(['name' => 'export']);
	Assert::same('export', PrivilegeResolver::forSignal($articles, 'action'));

	$articles = (new BlogPresenter)['articles'];
	Assert::same('action', PrivilegeResolver::forSignal($articles, 'action'));
});


test('Privilege needs a privilege or a parameter', function () {
	Assert::exception(fn() => new Privilege, Nette\InvalidArgumentException::class);
});


test('A form is named by itself, or by the attribute of its factory', function () {
	$presenter = new BlogPresenter;
	Assert::same('archive', PrivilegeResolver::forSignal($presenter['articles-archive'], 'submit'));
	Assert::same('approve', PrivilegeResolver::forSignal($presenter['articles-comments'], 'submit'));
});


test('The attribute of a factory covers every signal of the component', function () {
	Assert::same('edit', PrivilegeResolver::forSignal((new BlogPresenter)['import'], 'upload'));
});
