<?php declare(strict_types = 1);

namespace App\Components\Contact;

use App\Model\Form;
use Nette\Application\UI\Control;
use Nette\ComponentModel\IComponent;

final class ContactControl extends Control
{

	/**
	 * Method createComponentForm() can't be used, Nette requires presenter for it
	 */
	protected function createComponent(string $name): ?IComponent
	{
		return $name === 'form' ? $this->createForm() : parent::createComponent($name);
	}

	private function createForm(): Form
	{
		$form = new Form();
		$form->setMethod('POST');

		$form->addText('name', 'Jméno');

		$form->addSubmit('send', 'Odeslat');

		$form->onSuccess[] = function (Form $form): void {
			bdump($form->getValues());
		};

		if ($form->isSuccess()) {
			$form->fireEvents();
		}

		return $form;
	}

}
