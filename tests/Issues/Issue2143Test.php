<?php

namespace Issues;

class Issue2143Test extends \Mpdf\BaseMpdfTest
{

	public function testKeptHeadingDoesNotPaintOverAdjacentFloat()
	{
		$this->mpdf->use_kwt = true;
		$this->mpdf->WriteHTML('<div style="border: 1px solid black">
			<div style="float: left; width: 49%"><h1>Left</h1></div>
			<div style="float: right; width: 49%">
				<h1 style="background-color: yellow">Right</h1>
				<table><tr><td>Cell</td></tr></table>
			</div>
		</div>');
		$this->mpdf->OutputBinaryData();

		$page = $this->mpdf->pages[1];
		$this->assertStringContainsString('(Left)', $page);
		$this->assertStringContainsString('(Right)', $page);
		// Only the right heading has a background. Its fill must stay in the right half.
		preg_match_all('/^([\d.]+) [\d.]+ [\d.]+ -[\d.]+ re f/m', $page, $fills);
		$this->assertNotEmpty($fills[1]);
		$this->assertGreaterThan($this->mpdf->wPt / 2, min($fills[1]));
	}

}
