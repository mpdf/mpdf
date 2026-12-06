<?php

namespace Issues;

class Issue2213Test extends \Mpdf\BaseMpdfTest
{

	/**
	 * @dataProvider provideVerticalAlign
	 */
	public function testRotatedHeaderCellKeepsItsVerticalAlignWhenTheHeaderIsRepeated($verticalAlign)
	{
		$th = '<th style="height: 3cm; width: 8mm; vertical-align: ' . $verticalAlign . '; text-rotate: 90">Day</th>';
		$html = '<table><thead><tr><th>Name</th>' . $th . '</tr></thead><tbody>';
		for ($i = 0; $i < 80; $i++) {
			$html .= '<tr><td>Row ' . $i . '</td><td>x</td></tr>';
		}
		$html .= '</tbody></table>';

		$this->mpdf->WriteHTML($html);

		$this->assertGreaterThan(1, count($this->mpdf->pages));

		// the header is repeated at the top of the second page, where the table starts on the first one
		$this->assertEqualsWithDelta(
			$this->getRotationOriginY($this->mpdf->pages[1]),
			$this->getRotationOriginY($this->mpdf->pages[2]),
			1.0
		);
	}

	public function provideVerticalAlign()
	{
		return [
			['top'],
			['middle'],
			['bottom'],
		];
	}

	private function getRotationOriginY($page)
	{
		$this->assertMatchesRegularExpression('/q 0\.00000 1\.00000 -1\.00000 0\.00000 ([\d.]+) ([\d.]+) cm/', $page);
		preg_match('/q 0\.00000 1\.00000 -1\.00000 0\.00000 ([\d.]+) ([\d.]+) cm/', $page, $m);

		return (float) $m[2];
	}

}
