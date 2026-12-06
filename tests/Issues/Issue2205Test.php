<?php

namespace Issues;

class Issue2205Test extends \Mpdf\BaseMpdfTest
{

	/**
	 * @dataProvider provideBadgeText
	 */
	public function testPercentageColumnDoesNotTakeTheMinimumWidthOfTheOtherColumns($badge, $expectedRuns)
	{
		$this->mpdf->WriteHTML('<table width="100%"><tr>
			<td style="white-space: nowrap; width: 1px;">Status label:</td>
			<td><table><tr><td>' . $badge . '</td></tr></table></td>
			<td width="100%">&nbsp;</td>
		</tr></table>');

		preg_match_all('/\((.*?)\) Tj/', $this->mpdf->pages[1], $m);

		// The nested table keeps at least its minimum width, so its words are not broken into single letters
		$this->assertSame(array_merge(['Status label:'], $expectedRuns, [' ']), $m[1]);
	}

	public function provideBadgeText()
	{
		return [
			['CREATED', ['CREATED']],
			['IN PROGRESS', ['IN', 'PROGRESS']],
			['AWAITING VALIDATION', ['AWAITING', 'VALIDATION']],
		];
	}

}
