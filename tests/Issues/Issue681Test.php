<?php

namespace Issues;

class Issue681Test extends \Mpdf\BaseMpdfTest
{

	/**
	 * Arabic text turns on bidi processing, which used to drop the empty chunk
	 * carrying an <a name> target, so internal links pointed nowhere.
	 *
	 * @dataProvider documentsWithArabicText
	 */
	public function testInternalLinkTargetSurvivesBidiProcessing($html)
	{
		$this->mpdf->cleanup();
		$this->mpdf = new \Mpdf\Mpdf();

		$this->mpdf->WriteHTML($html);

		$this->assertArrayHasKey('target', $this->mpdf->internallink);
		$this->assertNotEmpty($this->mpdf->links);

		foreach ($this->mpdf->links as $link) {
			$this->assertSame(2, $link[0]);
		}
	}

	public static function documentsWithArabicText()
	{
		return [
			'Arabic paragraph before the target' => ['<a href="#target">Link</a><p>العربية</p><pagebreak /><a name="target">Target</a>'],
			'right-to-left body' => ['<body dir="rtl"><a href="#target">اذهب</a><pagebreak /><h2><a name="target"></a>الهدف</h2></body>'],
			'target inside Arabic text' => ['<p>نص <a href="#target">رابط</a></p><pagebreak /><p>قبل <a name="target">الهدف</a> بعد</p>'],
			'several links to one target' => ['<a href="#target">1</a> <a href="#target">2</a><p>عربي</p><pagebreak /><a name="target">T</a>'],
		];
	}
}
