<?php

namespace Issues;

class Issue474Test extends \Mpdf\BaseMpdfTest
{

	public function testRelativeImageWithSpacesUnderLocalBasePath()
	{
		$this->mpdf->SetBasePath(__DIR__ . '/../data/img');
		$this->mpdf->showImageErrors = true;
		$this->mpdf->WriteHTML('<img src="bay eux.jpg" />');

		$this->assertStringContainsString('/Subtype /Image', $this->mpdf->OutputBinaryData());
	}

}
