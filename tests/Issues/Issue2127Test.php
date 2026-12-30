<?php

namespace Issues;

class Issue2127Test extends \Mpdf\BaseMpdfTest
{

	public function testAddPageOrientationIsKeptWhenPageCssIsUsed()
	{
		$this->mpdf->WriteHTML('<style>@page :first { margin-top: 30mm; } @page { margin-top: 10mm; }</style><p>one</p>');
		$this->mpdf->AddPage('L');
		$this->mpdf->WriteHTML('<p>two</p>');
		$this->mpdf->AddPage('P');
		$this->mpdf->WriteHTML('<p>three</p>');

		$this->assertGreaterThan($this->mpdf->pageDim[1]['w'], $this->mpdf->pageDim[1]['h']);
		$this->assertGreaterThan($this->mpdf->pageDim[2]['h'], $this->mpdf->pageDim[2]['w']);
		$this->assertGreaterThan($this->mpdf->pageDim[3]['w'], $this->mpdf->pageDim[3]['h']);
	}
}
