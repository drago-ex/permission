<?php declare(strict_types=1);

namespace Fixture\Blog;

use Drago\Permission\Add;
use Drago\Permission\Delete;
use Drago\Permission\Edit;
use Drago\Permission\Privilege;
use Drago\Permission\View;
use Nette\Application\UI\Control;
use Nette\Application\UI\Form;
use Nette\Application\UI\Presenter;


/** A presenter of the PrivilegeCatalog test, with the templates default.latte and categories.latte next to it. */
final class BlogPresenter extends Presenter
{
	public function actionEdit(int $id): void
	{
	}


	#[View]
	public function handlePing(): void
	{
	}


	public function renderDefault(): void
	{
	}


	protected function createComponentArticles(): ArticlesControl
	{
		return new ArticlesControl;
	}


	#[Edit]
	protected function createComponentImport(): ImportControl
	{
		return new ImportControl;
	}
}


final class ArticlesControl extends Control
{
	#[Add]
	public function handleAdd(): void
	{
	}


	public function handleDelete(int $id): void
	{
	}


	#[Delete]
	public function handleRemove(int $id): void
	{
	}


	#[Edit]
	public function handleSave(): void
	{
	}


	#[Privilege('publish')]
	public function handlePublish(int $id): void
	{
	}


	#[View]
	public function handlePreview(): void
	{
	}


	#[Privilege(parameter: 'name')]
	public function handleAction(string $name): void
	{
	}


	#[Privilege('approve')]
	protected function createComponentComments(): Form
	{
		return new Form;
	}


	protected function createComponentArchive(): Form
	{
		return new Form;
	}
}


/** Every signal of the component needs what its factory sets. */
final class ImportControl extends Control
{
	public function handleUpload(): void
	{
	}
}
