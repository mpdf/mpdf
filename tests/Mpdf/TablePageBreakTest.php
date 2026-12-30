<?php

namespace Mpdf;

class TablePageBreakTest extends BaseMpdfTest
{

	public function testPageBreakBeforeAvoidKeepsRowsOfDifferentHeightsTogether()
	{
		$this->mpdf->WriteHTML('<table>
			<tr><td style="height: 220mm">Filler</td></tr>
			<tr><td style="height: 30mm">First</td></tr>
			<tr style="page-break-before: avoid"><td style="height: 40mm">Second</td></tr>
			<tr><td>After</td></tr>
		</table>');

		$this->assertStringContainsString('Filler', $this->mpdf->pages[1]);
		$this->assertStringContainsString('First', $this->mpdf->pages[2]);
		$this->assertStringContainsString('Second', $this->mpdf->pages[2]);
	}

}
