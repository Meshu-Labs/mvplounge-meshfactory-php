<?php

namespace MvpLounge\MeshFactory\Element\Field;

use MvpLounge\MeshFactory\Abstract\FactoryElementFieldAbstract;
use MvpLounge\MeshFactory\Enum\FactoryElement;

if (!class_exists(FactoryElementFieldAbstract::class)) require_once __DIR__.'/../../Abstract/FactoryElementFieldAbstract.php';

final class MultiList extends FactoryElementFieldAbstract
{
	protected ?FactoryElement $FactoryElement = FactoryElement::FIELDSET;
	private array $choices = [];
	private array $selectedValues = [];
	private bool $selectionRequired = false;

	public function addOptions(array $options): static
	{
		$this->choices = $options;
		return $this;
	}

	public function addSelectedValues(array $values): static
	{
		$this->selectedValues = array_map('strval', $values);
		return $this;
	}

	public function addSelectionRequired(bool $required): static
	{
		$this->selectionRequired = $required;
		return $this;
	}

	protected function usesFieldLabelTag(): bool
	{
		return false;
	}

	public function getElementFieldControl(): string
	{
		$escape = static fn($value) => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
		$name = $escape($this->FactoryElementName ?? '');
		$label = $this->FactoryElementFieldLabel ?? '';
		$html = '<div class="mesh-multilist" data-multilist'.($this->selectionRequired ? ' data-required="true"' : '').($label !== '' ? ' role="group" aria-label="'.$escape($label).'"' : '').'>';
		if ($label !== '') $html .= '<strong>'.$escape($label).'</strong>';
		$html .= '<div class="mesh-multilist-search" hidden><label>Search <input type="search" autocomplete="off" data-multilist-search></label></div><p class="error" role="alert" data-multilist-error hidden>Select at least one item.</p><div class="mesh-multilist-columns"><section><strong>Available</strong><div class="mesh-multilist-available" data-multilist-available>';
		foreach ($this->choices as $value => $choice) {
			$label = is_array($choice) ? (string) ($choice['label'] ?? '') : (string) $choice;
			$group = is_array($choice) ? (string) ($choice['group'] ?? '') : '';
			$checked = in_array((string) $value, $this->selectedValues, true) ? ' checked' : '';
			$html .= '<label class="mesh-multilist-item" data-multilist-item data-search="'.$escape($label.' '.$group).'"><input type="checkbox" name="'.$name.'" value="'.$escape($value).'"'.$checked.'><span>'.$escape($label).'</span>';
			if ($group !== '') $html .= '<small>'.$escape($group).'</small>';
			$html .= '</label>';
		}
		return $html.'</div></section><section data-multilist-selected-section hidden><strong>Selected</strong><div class="mesh-multilist-selected" data-multilist-selected></div></section></div></div>';
	}
}