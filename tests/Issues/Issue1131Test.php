<?php

namespace Issues;

class Issue1131Test extends \Mpdf\BaseMpdfTest
{

	public function testMovingParagraphPreservesFirstPageBackgroundAndFooter()
	{
		$this->mpdf->WriteHTML('<style>
			@page { background-color: green; footer: continuation; header: html_next; }
			@page :first { background-color: red; footer: letter; header: html_first; margin-header: 5mm; }
			p { margin: 0; line-height: 6mm; page-break-inside: avoid; }
		</style>
		<htmlpageheader name="first">Sender</htmlpageheader>
		<htmlpageheader name="next">Page two</htmlpageheader>
		<htmlpagefooter name="letter">Letterhead</htmlpagefooter>
		<htmlpagefooter name="continuation">Continued</htmlpagefooter>
		<div style="background-color: blue">Paid</div>');
		$this->mpdf->SetY(270);
		$this->mpdf->WriteHTML('<p>Alpha<br>Beta<br>Gamma</p>');
		$this->mpdf->OutputBinaryData();

		$this->assertCount(2, $this->mpdf->pages);
		$first = $this->mpdf->pages[1];
		$second = $this->mpdf->pages[2];
		$this->assertStringContainsString('Paid', $first);
		foreach (['Alpha', 'Beta', 'Gamma'] as $line) {
			$this->assertStringNotContainsString($line, $first);
			$this->assertSame(1, substr_count($second, $line));
		}

		$this->assertSame(1, substr_count($first, 'Letterhead'));
		$this->assertSame(1, substr_count($first, 'Sender'));
		$this->assertStringNotContainsString('Page two', $first);
		$this->assertSame(1, substr_count($second, 'Page two'));
		$this->assertStringNotContainsString('Continued', $first);
		$this->assertSame(1, substr_count($second, 'Continued'));
		$this->assertStringNotContainsString('Letterhead', $second);
		$this->assertSame(1, substr_count($first, '1.000 0.000 0.000 rg'));
		$this->assertSame(1, substr_count($first, '0.000 0.000 1.000 rg'));
		$this->assertStringNotContainsString('0.000 0.502 0.000 rg', $first);
		$this->assertSame(1, substr_count($second, '0.000 0.502 0.000 rg'));
	}

}
