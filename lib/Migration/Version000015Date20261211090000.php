<?php

declare(strict_types=1);

namespace OCA\SchoolPlanner\Migration;

use Closure;
use Doctrine\DBAL\Types\Type;
use OCP\DB\ISchemaWrapper;
use OCP\DB\Types as DbTypes;
use OCP\Migration\IOutput;
use OCP\Migration\SimpleMigrationStep;

/**
 * Lehrerhinweis und Stundenziel auf TEXT umstellen.
 *
 * Beide Felder lagen als string(255) in der Datenbank. Ein etwas längerer
 * Hinweis – rund 280 Zeichen reichen – wurde von der Datenbank abgelehnt und
 * endete als HTTP 500. Es sind freie Textfelder ohne fachlichen Grund für eine
 * Längengrenze; TEXT ist hier das passende Format.
 *
 * changeColumn wird bewusst ohne vorherigen Typvergleich aufgerufen: Steht die
 * Spalte schon auf TEXT, erzeugt der Schema-Vergleich schlicht keine Änderung.
 * Ein Vergleich über den Typnamen wäre dagegen von der DBAL-Fassung abhängig.
 */
class Version000015Date20261211090000 extends SimpleMigrationStep {
	/**
	 * @param array<string, mixed> $options
	 */
	public function changeSchema(IOutput $output, Closure $schemaClosure, array $options): ?ISchemaWrapper {
		/** @var ISchemaWrapper $schema */
		$schema = $schemaClosure();

		$text = [
			'type' => Type::getType(DbTypes::TEXT),
			'length' => null,
			'notnull' => false,
			'default' => null,
		];

		if ($schema->hasTable('schoolplanner_items')) {
			$table = $schema->getTable('schoolplanner_items');
			if ($table->hasColumn('teacher_note')) {
				$table->changeColumn('teacher_note', $text);
			}
		}

		if ($schema->hasTable('schoolplanner_lessons')) {
			$table = $schema->getTable('schoolplanner_lessons');
			if ($table->hasColumn('goal')) {
				$table->changeColumn('goal', $text);
			}
		}

		return $schema;
	}
}
