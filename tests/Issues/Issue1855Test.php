<?php

namespace Issues;

use Mpdf\Mpdf;

class Issue1855Test extends \Mpdf\BaseMpdfTest
{

	/**
	 * @dataProvider spanningCellsProvider
	 */
	public function testPackedCollapsedTableWithSpanningCells($rows)
	{
		$html = '<style>table { border-collapse: collapse; } td { border: 1px solid #000000; } .thick { border: 3px double #ff0000; }</style>'
			. '<table>' . $rows . '</table>';

		$this->mpdf->WriteHTML($html);

		$packed = new Mpdf(['mode' => 'c', 'packTableData' => true]);
		$packed->WriteHTML($html);

		$this->assertSame($this->mpdf->pages, $packed->pages);

		$packed->cleanup();
	}

	public static function spanningCellsProvider()
	{
		return [
			'colspan below a cell' => ['<tr><td>A</td><td>B</td><td>C</td></tr><tr><td colspan="2">D</td><td>E</td></tr>'],
			'rowspan to the right of a cell' => ['<tr><td>A</td><td rowspan="2">B</td></tr><tr><td>C</td></tr>'],
			'colspan and rowspan next to thicker borders' => [
				'<tr><td class="thick">A</td><td class="thick">B</td><td rowspan="2">C</td></tr>'
				. '<tr><td colspan="2">D</td></tr>'
				. '<tr><td>E</td><td class="thick" colspan="2">F</td></tr>'
			],
		];
	}

}
